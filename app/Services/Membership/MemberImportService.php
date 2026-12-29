<?php

namespace App\Services\Membership;

use App\Models\AuditLog;
use App\Models\Department;
use App\Models\Member;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class MemberImportService
{
    /**
     * Parse CSV rows and classify each row as valid, duplicate, or invalid.
     *
     * @return array{rows: array<int, array<string, mixed>>, summary: array<string, int>}
     */
    public function previewCsv(string $filePath): array
    {
        $handle = fopen($filePath, 'r');
        if ($handle === false) {
            return ['rows' => [], 'summary' => ['total' => 0, 'valid' => 0, 'duplicate' => 0, 'invalid' => 0]];
        }

        $headers = fgetcsv($handle);
        if (!$headers) {
            fclose($handle);
            return ['rows' => [], 'summary' => ['total' => 0, 'valid' => 0, 'duplicate' => 0, 'invalid' => 0]];
        }

        $headers = array_map(fn ($h) => Str::snake(trim((string) $h)), $headers);

        $rows = [];
        $summary = ['total' => 0, 'valid' => 0, 'duplicate' => 0, 'invalid' => 0];

        while (($data = fgetcsv($handle)) !== false) {
            if (count(array_filter($data, fn ($v) => trim((string) $v) !== '')) === 0) {
                continue;
            }

            $summary['total']++;
            $assoc = [];
            foreach ($headers as $idx => $key) {
                $assoc[$key] = isset($data[$idx]) ? trim((string) $data[$idx]) : null;
            }

            $firstName = $assoc['first_name'] ?? '';
            $lastName = $assoc['last_name'] ?? '';
            $phone = $assoc['phone'] ?? '';
            $email = !empty($assoc['email']) ? strtolower($assoc['email']) : null;
            $memberNumber = !empty($assoc['member_number']) ? $assoc['member_number'] : null;

            $errors = [];
            if ($firstName === '' || $lastName === '') {
                $errors[] = 'First and last name are required.';
            }
            if ($phone === '') {
                $errors[] = 'Phone number is required.';
            }
            if ($email !== null && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = 'Invalid email format.';
            }

            $isDuplicate = false;
            if (empty($errors)) {
                $dupQuery = Member::query()->where('phone', $phone);
                if ($email) {
                    $dupQuery->orWhere('email', $email);
                }
                if ($memberNumber) {
                    $dupQuery->orWhere('member_number', $memberNumber);
                }
                $isDuplicate = $dupQuery->exists();
            }

            $status = !empty($errors) ? 'invalid' : ($isDuplicate ? 'duplicate' : 'valid');
            $summary[$status]++;

            $rows[] = [
                'member_number' => $memberNumber,
                'first_name' => $firstName,
                'middle_name' => $assoc['middle_name'] ?? null,
                'last_name' => $lastName,
                'gender' => $assoc['gender'] ?? null,
                'date_of_birth' => $assoc['date_of_birth'] ?? null,
                'phone' => $phone,
                'email' => $email,
                'address' => $assoc['address'] ?? null,
                'date_joined' => $assoc['date_joined'] ?? null,
                'department' => $assoc['department'] ?? null,
                'emergency_contact_name' => $assoc['emergency_contact_name'] ?? null,
                'emergency_contact_phone' => $assoc['emergency_contact_phone'] ?? null,
                'import_status' => $status,
                'errors' => $errors,
            ];
        }

        fclose($handle);

        return ['rows' => $rows, 'summary' => $summary];
    }

    /**
     * Commit validated rows into the members table.
     *
     * @param array<int, array<string, mixed>> $rows
     */
    public function commit(array $rows): int
    {
        $imported = 0;

        DB::transaction(function () use ($rows, &$imported) {
            foreach ($rows as $row) {
                if (($row['import_status'] ?? '') !== 'valid') {
                    continue;
                }

                $memberNumber = $row['member_number'] ?: $this->generateMemberNumber();

                $member = Member::create([
                    'member_number' => $memberNumber,
                    'first_name' => $row['first_name'],
                    'middle_name' => $row['middle_name'] ?: null,
                    'last_name' => $row['last_name'],
                    'gender' => $row['gender'] ?: null,
                    'date_of_birth' => !empty($row['date_of_birth']) ? $row['date_of_birth'] : null,
                    'phone' => $row['phone'],
                    'email' => $row['email'] ?: null,
                    'address' => $row['address'] ?: null,
                    'date_joined' => !empty($row['date_joined']) ? $row['date_joined'] : now('Africa/Accra')->toDateString(),
                    'status' => 'active',
                    'emergency_contact_name' => $row['emergency_contact_name'] ?: null,
                    'emergency_contact_phone' => $row['emergency_contact_phone'] ?: null,
                ]);

                if (!empty($row['department'])) {
                    $dept = Department::where('name', $row['department'])->first();
                    if ($dept) {
                        $member->departments()->syncWithoutDetaching([
                            $dept->id => ['position' => 'member', 'joined_at' => now('Africa/Accra')->toDateString(), 'status' => 'active'],
                        ]);
                    }
                }

                $imported++;
            }

            AuditLog::record('members.bulk_imported', null, ['count' => $imported]);
        });

        return $imported;
    }

    public function generateMemberNumber(): string
    {
        $year = now('Africa/Accra')->format('Y');
        $nextId = (Member::withTrashed()->max('id') ?? 0) + 1;

        return sprintf('LWM-%s-%04d', $year, $nextId);
    }
}
