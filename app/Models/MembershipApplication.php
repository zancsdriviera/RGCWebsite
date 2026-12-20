<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MembershipApplication extends Model
{
    protected $fillable = [
        'family_name', 'given_name', 'middle_name',
        'address', 'billing_address',
        'cell_no', 'email', 'tel_no',
        'date_of_birth', 'place_of_birth',
        'nationality', 'civil_status', 'sex',
        'passport_id_no', 'tin',
        'college_university', 'degree_obtained', 'photo_2x2',
        'company_name', 'job_title', 'company_address',
        'type_of_business', 'business_tel_no', 'business_fax_no',
        'spouse_name', 'spouse_dob', 'spouse_place_of_birth',
        'spouse_nationality', 'spouse_company_name', 'spouse_job_title',
        'spouse_company_address', 'spouse_type_of_business',
        'spouse_business_tel_no', 'spouse_business_fax_no',
        'spouse_membership_card', 'children',
        'other_golf_clubs', 'class_of_membership',
        'membership_type', 'transfer_of_share_cert',
        'preferred_billing_address',
        'committee_snapshot',
    ];

    protected $casts = [
        'children' => 'array',
        'other_golf_clubs' => 'array',
        'membership_type' => 'array',
        'committee_snapshot' => 'array',
        'date_of_birth' => 'date',
        'spouse_dob' => 'date',
    ];

    protected $appends = [
        'committee_for_display',
    ];

    /**
     * Return the committee assigned to this application.
     * Older applications without a snapshot use the original committee.
     */
    public function getCommitteeForDisplayAttribute(): array
    {
        $committee = $this->committee_snapshot;

        if (is_string($committee)) {
            $decoded = json_decode($committee, true);
            $committee = is_array($decoded) ? $decoded : [];
        }

        if (!is_array($committee)) {
            $committee = [];
        }

        $committee = array_values(array_filter(
            $committee,
            fn ($member) =>
                is_array($member) && !empty($member['name'])
        ));

        // Backward compatibility for applications created
        // before committee snapshots were introduced.
        if (empty($committee)) {
            $committee = self::legacyCommitteeMembers();
        }

        // Always put the Chairman first.
        usort($committee, function ($a, $b) {
            $positionA = strtolower(trim($a['position'] ?? ''));
            $positionB = strtolower(trim($b['position'] ?? ''));

            $rankA = preg_match('/^chairman\b/', $positionA) ? 0 : 1;
            $rankB = preg_match('/^chairman\b/', $positionB) ? 0 : 1;

            return $rankA <=> $rankB;
        });

        return $committee;
    }

    /**
     * Original committee from the previous PDF implementation.
     */
    public static function legacyCommitteeMembers(): array
    {
        return [
            [
                'name' => 'RAFAEL C. VALENCIA',
                'position' => 'Chairman, Membership Committee',
            ],
            [
                'name' => 'EDWARD E. CARRANZA',
                'position' => 'Member',
            ],
            [
                'name' => 'JEONG SOON HWANG',
                'position' => 'Member',
            ],
        ];
    }
}
