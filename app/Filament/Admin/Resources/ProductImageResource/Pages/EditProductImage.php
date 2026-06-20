<?php

namespace App\Filament\Admin\Resources\ProductImageResource\Pages;

use App\Filament\Admin\Resources\ProductImageResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;

class EditProductImage extends EditRecord
{
    protected static string $resource = ProductImageResource::class;
    
    protected function mutateFormDataBeforeFill(array $data): array
    {
        // For editing single image, show it in repeater format
        return [
            'product_id' => $data['product_id'],
            'images' => [
                [
                    'image_path' => $data['image_path'] ?? null,
                    'alt_text' => $data['alt_text'] ?? '',
                    'is_main' => $data['is_main'] ?? false,
                    'sort_order' => $data['sort_order'] ?? 0,
                ]
            ],
        ];
    }
    
    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        // Update the single image
        if (isset($data['images'][0])) {
            $record->update($data['images'][0]);
        }
        return $record;
    }
    
    protected function getActions(): array
    {
        return [
            Actions\DeleteAction::make(),
            Actions\Action::make('addMore')
                ->label('Add More Images')
                ->icon('heroicon-o-plus-circle')
                ->color('success')
                ->url(fn () => ProductImageResource::getUrl('create', [
                    'product_id' => $this->record->product_id
                ])),
        ];
    }
    
    protected function getRedirectUrl(): string
    {
        return ProductImageResource::getUrl('index');
    }
}