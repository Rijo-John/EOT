<?php

namespace App\Console\Commands;

use App\Models\Designation;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SyncHeadsData extends Command
{
    protected $signature = 'sync:heads-data';
    protected $description = 'Sync employee and designation data from HEADS API';

    public function handle()
    {
        $this->info('Starting HEADS API sync...');
        try {
            $response = Http::timeout(30)->post(config('app.heads_api_url'));
            if (!$response->successful()) {
                throw new \Exception('API request failed with status: ' . $response->status());
            }
            $data = $response->json();
            if (!isset($data['EmployeeInfoList']) || !isset($data['DesInfo'])) {
                throw new \Exception('Invalid API response structure');
            }
            $this->syncDesignations($data['DesInfo']);
            $this->syncEmployees($data['EmployeeInfoList']);
            Log::info('HEADS API sync completed', [
                'employees' => count($data['EmployeeInfoList']),
                'designations' => count($data['DesInfo']),
                'timestamp' => now(),
            ]);
            $this->info('Sync completed successfully.');
        } catch (\Exception $e) {
            Log::error('HEADS API sync failed', [ 'error' => $e->getMessage() ]);
            $this->error('Sync failed: '.$e->getMessage());
            return 1;
        }
        return 0;
    }

    private function syncDesignations(array $designations)
    {
        foreach ($designations as $desData) {
            Designation::updateOrCreate(
                ['designation_xid' => $desData['DesiginationXId']],
                ['designation' => $desData['Designation']]
            );
        }
    }

    private function syncEmployees(array $employees)
    {
        foreach ($employees as $empData) {
            $employeeId = $empData['EmployeeId'] ?? null;
            $email = $empData['EmpMail'] ?? null;

            // Find existing user by employee_id first, then by email
            $user = null;
            if ($employeeId) {
                $user = User::where('employee_id', $employeeId)->first();
            }
            if (!$user && $email) {
                $user = User::where('email', $email)->first();
            }

            // If no existing user found, create new one
            if (!$user) {
                $user = new User();
            }

            // Update all fields (this handles both new inserts and updates)
            $user->employee_id = $employeeId;
            $user->emp_code = $empData['EmpCode'] ?? '';
            $user->first_name = $empData['FirstName'] ?? '';
            $user->last_name = $empData['LastName'] ?? '';
            $user->emp_name = $empData['EmpName'] ?? trim(($empData['FirstName'] ?? '').' '.($empData['LastName'] ?? ''));
            $user->username = $empData['UserName'] ?? '';
            $user->email = $email;
            $user->designation_xid = $empData['DesignationXid'] ?? null;
            $user->designation = $empData['Designation'] ?? '';
            $user->branch = $empData['Branch'] ?? '';
            $user->practise = $empData['Practise'] ?? '';
            $user->emp_status = $empData['EmpStatus'] ?? '';
            $user->date_of_join = \Carbon\Carbon::parse($empData['DateOfJoin'] ?? now())->format('Y-m-d');
            
            // Only set password for new users (don't overwrite existing passwords)
            if (!$user->exists) {
                $user->password = null; // New users get no password by default
            }
            
            $user->save();
        }
    }
}


