<?php

namespace App\Http\Controllers;

use App\Services\ReferensiJdihService;
use App\Services\JdihReferenceChanges;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class JdihReferenceController extends Controller
{
    private function authorizeDataset(string $dataset): array
    {
        $user = auth()->user();

        abort_unless($user, 403);

        $config = ReferensiJdihService::definition($dataset);

        if ($user->isSuperAdmin() || $user->isIntram()) {
            return $config;
        }

        $modaMap = [
            1 => 'darat',
            2 => 'pelayaran',
            3 => 'penerbangan',
            4 => 'perkeretaapian',
        ];

        abort_unless(
            $user->isModa() &&
            isset($modaMap[(int) $user->id_moda]) &&
            $config[0] === $modaMap[(int) $user->id_moda],
            403
        );

        return $config;
    }

    public function edit(
        string $dataset,
        string $record,
        JdihReferenceChanges $changes
    ) {
        $config = $this->authorizeDataset($dataset);

        $fields = JdihReferenceChanges::fields($config[4]);

        if ($dataset === 'terminal-a') {
            unset($fields['distance_km']);
        }

        [$row, $history, $original] = $record === 'new'
            ? [[], collect(), null]
            : $changes->record($dataset, $record);

        $masterRoles = \App\Services\JdihMasterRegions::roles($dataset);
        $masterOptions = \App\Services\JdihMasterRegions::options();

        return view('fasilitas.jdih-edit', compact(
            'dataset',
            'record',
            'config',
            'fields',
            'row',
            'history',
            'original',
            'masterRoles',
            'masterOptions'
        ));
    }

    public function save(
        Request $request,
        string $dataset,
        string $record,
        JdihReferenceChanges $changes
    ) {
        $config = $this->authorizeDataset($dataset);

        $valid = $request->validate([
            'action' => 'required|in:save,delete,restore',
            'revision' => 'required|integer|min:0',
            'reason' => 'required|string|max:500',
            'fields' => 'nullable|array',
        ]);

        $action = $valid['action'];
        $revision = (int) $valid['revision'];
        $payload = null;

        if ($record === 'new') {
            abort_unless(
                $action === 'save' && $revision === 0,
                422
            );

            $record = 'n-' . Str::uuid();
            $action = 'create';
        } else {
            [$row, $history, $original] =
                $changes->record($dataset, $record);

            abort_unless(
                $revision === $row['_jdih_revision'],
                409,
                'Data telah berubah. Muat ulang halaman.'
            );

            if ($action === 'save') {
                abort_if($row['_jdih_deleted'], 422);
                $action = 'update';
            }

            if ($action === 'delete') {
                abort_if($row['_jdih_deleted'], 422);

                $last = $history->last();

                $payload = $last?->payload === null
                    ? null
                    : json_decode(
                        $last->payload,
                        true,
                        512,
                        JSON_THROW_ON_ERROR
                    );
            }

            if ($action === 'restore') {
                abort_if(!$revision, 422);

                if ($original === null) {
                    abort_unless($row['_jdih_deleted'], 422);

                    $payload = json_decode(
                        $history->last()->payload,
                        true,
                        512,
                        JSON_THROW_ON_ERROR
                    );
                }
            }
        }

        if (in_array($action, ['create', 'update'], true)) {
            $fields = JdihReferenceChanges::fields($config[4]);

            if ($dataset === 'terminal-a') {
                unset($fields['distance_km']);
            }

            $payload = $changes->validatePayload(
                $valid['fields'] ?? [],
                $fields,
                $dataset
            );

            $payload['master_regions'] =
                \App\Services\JdihMasterRegions::validate(
                    $request->input('master_regions'),
                    $dataset
                );

            if ($request->has('point_regions')) {
                abort_unless(
                    isset($fields['stops']) ||
                    isset($fields['route_name']),
                    422
                );

                $names =
                    \App\Services\JdihMasterRegions::dynamicNames(
                        $payload,
                        $dataset
                    );

                $payload['point_regions'] =
                    \App\Services\JdihMasterRegions::validatePoints(
                        $request->input('point_regions'),
                        $names
                    );
            }
        }

        $changes->append(
            $dataset,
            $record,
            $revision,
            $action,
            $payload,
            $valid['reason']
        );

        return redirect()
            ->route('fasilitas.index', [
                'tab' => 'jdih',
                'moda' => $config[0],
                'dataset' => $dataset,
            ])
            ->with(
                'success',
                'Perubahan referensi tersimpan.'
            );
    }
}