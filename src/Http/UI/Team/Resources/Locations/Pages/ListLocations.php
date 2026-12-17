<?php

declare(strict_types=1);

namespace Rimba\Floorplan\Http\UI\Team\Resources\Locations\Pages;

use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;
use Rimba\Floorplan\Http\UI\Team\Resources\Locations\LocationResource;

final class ListLocations extends ListRecords
{
    protected static string $resource = LocationResource::class;

    public function getTabs(): array
    {
        return [
            'all' => Tab::make('All'),

            'with_floorplan' => Tab::make('With Floor Plan')
                ->modifyQueryUsing(
                    fn (Builder $query): Builder => $query
                        ->whereNotNull('attributes->floorplan_img')
                        ->where('attributes->floorplan_img', '!=', '')
                ),

            'without_floorplan' => Tab::make('Without Floor Plan')
                ->modifyQueryUsing(
                    fn (Builder $query): Builder => $query
                        ->where(function (Builder $query): void {
                            $query
                                ->whereNull('attributes->floorplan_img')
                                ->orWhere('attributes->floorplan_img', '');
                        })
                ),
        ];
    }
}
