<?php

namespace App\Filament\Admin\Resources\ProductImageResource\Pages;

use App\Filament\Admin\Resources\ProductImageResource;
use App\Models\Product;
use App\Models\ProductImage;
use Filament\Actions;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class CreateProductImage extends CreateRecord
{
    protected static string $resource = ProductImageResource::class;
    
    private ?int $productId = null;
    private int $createdCount = 0;
    
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $this->productId = $data['product_id'] ?? null;
        return $data;
    }
    
    protected function handleRecordCreation(array $data): Model
    {
        if (!$this->productId) {
            Notification::make()
                ->title('Error')
                ->body('Please select a product first.')
                ->danger()
                ->send();
            throw new \Exception('Product selection required.');
        }
        
        $product = Product::find($this->productId);
        if (!$product) {
            throw new \Exception("Product not found.");
        }
        
        $currentCount = $product->images()->count();
        $imagesData = $data['images'] ?? [];
        $newCount = count($imagesData);
        
        // Validate max 5 images
        if ($currentCount + $newCount > 5) {
            $canAdd = 5 - $currentCount;
            throw new \Exception("Can only add {$canAdd} more image(s) to this product.");
        }
        
        $createdImages = [];
        
        foreach ($imagesData as $imageData) {
            $createdImages[] = $product->images()->create($imageData);
            $this->createdCount++;
        }
        
        // Set first as main if no main exists
        if (!$product->images()->where('is_main', true)->exists() && !empty($createdImages)) {
            $createdImages[0]->update(['is_main' => true]);
        }
        
        // Return the first created image model
        return $createdImages[0] ?? new ProductImage();
    }
    
    protected function getCreatedNotificationTitle(): ?string
    {
        return $this->createdCount > 0 ? "{$this->createdCount} image(s) added successfully" : null;
    }
    
    protected function getRedirectUrl(): string
    {
        return ProductImageResource::getUrl('index');
    }
    
    protected function getFormActions(): array
    {
        return [
            $this->getCreateFormAction()
                ->label('Save All Images'),
            $this->getCancelFormAction(),
        ];
    }
}