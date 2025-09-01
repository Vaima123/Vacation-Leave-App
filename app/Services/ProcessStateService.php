<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ProcessStateService
{
    // Process state constants
    const EDITING = 'editing';                    // Stage 1: Initial editing
    const PROCESS_IN_MA = 'process_in_ma';        // Stage 2: MA processing
    const RETURNED_EDIT = 'returned_edit';        // Stage 3: Returned for editing
    const HOD_PROCESS = 'hod_process';           // Stage 4: HOD processing
    const DEAN_PROCESS = 'dean_process';         // Stage 5: Dean processing
    const VC_APPROVE = 'vc_approve';             // Stage 6: VC approval
    const MA_FINAL_EDIT = 'ma_final_edit';       // Stage 7: MA final edit
    const MA_FINALIZE = 'ma_finalize';           // Stage 8: MA finalize

    /**
     * Get process state details
     */
    public static function getProcessStateDetails($state)
    {
        $states = [
            self::EDITING => [
                'id' => 1,
                'name' => 'Editing',
                'description' => 'Applicant is editing the application',
                'color' => 'secondary',
                'icon' => 'bi-pencil'
            ],
            self::PROCESS_IN_MA => [
                'id' => 2,
                'name' => 'Process in MA',
                'description' => 'Application is being processed by MA',
                'color' => 'primary',
                'icon' => 'bi-gear'
            ],
            self::RETURNED_EDIT => [
                'id' => 3,
                'name' => 'Returned for Edit',
                'description' => 'Application returned to applicant for editing',
                'color' => 'warning',
                'icon' => 'bi-arrow-return-left'
            ],
            self::HOD_PROCESS => [
                'id' => 4,
                'name' => 'HOD Process',
                'description' => 'Application is with Head of Department',
                'color' => 'info',
                'icon' => 'bi-person-badge'
            ],
            self::DEAN_PROCESS => [
                'id' => 5,
                'name' => 'Dean Process',
                'description' => 'Application is with Dean',
                'color' => 'success',
                'icon' => 'bi-person-vcard'
            ],
            self::VC_APPROVE => [
                'id' => 6,
                'name' => 'VC Approval',
                'description' => 'Application is with Vice Chancellor',
                'color' => 'dark',
                'icon' => 'bi-award'
            ],
            self::MA_FINAL_EDIT => [
                'id' => 7,
                'name' => 'MA Final Edit',
                'description' => 'Application returned to MA for final editing',
                'color' => 'primary',
                'icon' => 'bi-pencil-square'
            ],
            self::MA_FINALIZE => [
                'id' => 8,
                'name' => 'Finalized',
                'description' => 'Application finalized and ready for print',
                'color' => 'success',
                'icon' => 'bi-check-circle'
            ]
        ];

        return $states[$state] ?? null;
    }

    /**
     * Get all process states
     */
    public static function getAllProcessStates()
    {
        return [
            self::EDITING,
            self::PROCESS_IN_MA,
            self::RETURNED_EDIT,
            self::HOD_PROCESS,
            self::DEAN_PROCESS,
            self::VC_APPROVE,
            self::MA_FINAL_EDIT,
            self::MA_FINALIZE
        ];
    }

    /**
     * Update process state
     */
    public static function updateProcessState($requestId, $newState, $comments = null, $role = null)
    {
        $updateData = [
            'process_state' => $newState,
            'updated_at' => now()
        ];

        // Set timestamp based on state
        switch ($newState) {
            case self::PROCESS_IN_MA:
                $updateData['submitted_at'] = now();
                break;
            case self::RETURNED_EDIT:
                $updateData['returned_at'] = now();
                break;
            case self::HOD_PROCESS:
                $updateData['hod_processed_at'] = now();
                break;
            case self::DEAN_PROCESS:
                $updateData['dean_processed_at'] = now();
                break;
            case self::VC_APPROVE:
                $updateData['vc_approved_at'] = now();
                break;
            case self::MA_FINAL_EDIT:
                $updateData['ma_final_edited_at'] = now();
                break;
            case self::MA_FINALIZE:
                $updateData['finalized_at'] = now();
                break;
        }

        // Set comments based on role
        if ($comments) {
            switch ($role) {
                case 'ma':
                    $updateData['ma_comments'] = $comments;
                    break;
                case 'hod':
                    $updateData['hod_comments'] = $comments;
                    break;
                case 'dean':
                    $updateData['dean_comments'] = $comments;
                    break;
                case 'vc':
                    $updateData['vc_comments'] = $comments;
                    break;
            }
        }

        return DB::table('vacation_leave_requests')
            ->where('id', $requestId)
            ->update($updateData);
    }

    /**
     * Get process timeline for a request
     */
    public static function getProcessTimeline($requestId)
    {
        $request = DB::table('vacation_leave_requests')
            ->where('id', $requestId)
            ->first();

        if (!$request) {
            return [];
        }

        $timeline = [];
        $states = self::getAllProcessStates();
        
        foreach ($states as $state) {
            $details = self::getProcessStateDetails($state);
            $timestamp = null;
            $comments = null;

            switch ($state) {
                case self::EDITING:
                    $timestamp = $request->created_at;
                    break;
                case self::PROCESS_IN_MA:
                    $timestamp = $request->submitted_at;
                    $comments = $request->ma_comments;
                    break;
                case self::RETURNED_EDIT:
                    $timestamp = $request->returned_at;
                    $comments = $request->ma_comments;
                    break;
                case self::HOD_PROCESS:
                    $timestamp = $request->hod_processed_at;
                    $comments = $request->hod_comments;
                    break;
                case self::DEAN_PROCESS:
                    $timestamp = $request->dean_processed_at;
                    $comments = $request->dean_comments;
                    break;
                case self::VC_APPROVE:
                    $timestamp = $request->vc_approved_at;
                    $comments = $request->vc_comments;
                    break;
                case self::MA_FINAL_EDIT:
                    $timestamp = $request->ma_final_edited_at;
                    $comments = $request->ma_comments;
                    break;
                case self::MA_FINALIZE:
                    $timestamp = $request->finalized_at;
                    $comments = $request->ma_comments;
                    break;
            }

            $timeline[] = [
                'state' => $state,
                'details' => $details,
                'timestamp' => $timestamp,
                'comments' => $comments,
                'completed' => $timestamp !== null
            ];
        }

        return $timeline;
    }

    /**
     * Check if state transition is valid
     */
    public static function isValidTransition($currentState, $newState)
    {
        $validTransitions = [
            self::EDITING => [self::PROCESS_IN_MA],
            self::PROCESS_IN_MA => [self::RETURNED_EDIT, self::HOD_PROCESS],
            self::RETURNED_EDIT => [self::PROCESS_IN_MA],
            self::HOD_PROCESS => [self::DEAN_PROCESS],
            self::DEAN_PROCESS => [self::VC_APPROVE],
            self::VC_APPROVE => [self::MA_FINAL_EDIT],
            self::MA_FINAL_EDIT => [self::MA_FINALIZE],
            self::MA_FINALIZE => [] // Final state
        ];

        return in_array($newState, $validTransitions[$currentState] ?? []);
    }
}
