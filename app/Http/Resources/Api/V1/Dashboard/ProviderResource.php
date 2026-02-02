<?php

namespace App\Http\Resources\Api\V1\Dashboard;

use App\Enum\AnnouncementStatusEnum;
use App\Models\AnnouncementUser;
use Illuminate\Http\Resources\Json\JsonResource;

class ProviderResource extends JsonResource
{
    public function toArray($request): array
    {
        $announcementsQuery = $this->Announcements();

        $announcementIds = $announcementsQuery->pluck('id');

        $joinedUsersCount = AnnouncementUser::whereIn('announcement_id', $announcementIds)
            ->where('user_id', $this->id)
            ->count();

        $totalPayed = $this->Announcements()
            ->where('payemnt_status', 'payed')
            ->selectRaw('SUM(package_price + tax_in_value) as total')
            ->value('total');

        $data = [
            'total_announcement_count'     => $announcementsQuery->count(),
            'published_announcement_count' => $announcementsQuery->where('status', AnnouncementStatusEnum::PUBLISHED)->count(),
            'finished_announcement_count'  => $announcementsQuery->where('status', AnnouncementStatusEnum::FINISHED)->count(),
            'joined_users'                 => $joinedUsersCount,
            'total_payed'                  => (float) $totalPayed,
            'joined_at'                    => $this->created_at->format('Y-m-d'),
        ];
        $prent =  parent::toArray($request);

        return array_merge($prent, $data);
    }
}
