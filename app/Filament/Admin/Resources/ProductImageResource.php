<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\ProductImageResource\Pages;
use App\Models\Product;
use App\Models\ProductImage;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Collection;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\DB;
use Filament\Forms\Get;
use Filament\Forms\Set;

class ProductImageResource extends Resource
{
    protected static ?string $model = ProductImage::class;

    protected static ?string $navigationIcon = 'heroicon-o-photo';
    protected static ?string $navigationGroup = 'Shop Management';
    protected static ?int $navigationSort = 4;
    protected static ?string $recordTitleAttribute = 'alt_text';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                // Product Selection Section
                Forms\Components\Section::make('Product Selection')
                    ->description('Select a product to add gallery images')
                    ->schema([
                        Forms\Components\Select::make('product_id')
                            ->label('Product')
                            ->relationship('product', 'name')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->live()
                            ->afterStateUpdated(function ($state, Set $set, Get $get) {
                                if ($state) {
                                    $existingCount = ProductImage::where('product_id', $state)->count();
                                    $remaining = 5 - $existingCount;
                                    $set('remaining_slots', $remaining);
                                    $set('existing_count', $existingCount);
                                    
                                    // Update repeater items
                                    $currentItems = $get('images') ?? [];
                                    if (count($currentItems) > $remaining) {
                                        $set('images', array_slice($currentItems, 0, $remaining));
                                    }
                                }
                            })
                            ->suffixAction(
                                Forms\Components\Actions\Action::make('viewProduct')
                                    ->icon('heroicon-o-arrow-top-right-on-square')
                                    ->action(function ($get) {
                                        $productId = $get('product_id');
                                        if ($productId) {
                                            return redirect()->to(
                                                ProductResource::getUrl('edit', ['record' => $productId]) . '?activeTab=2'
                                            );
                                        }
                                    })
                                    ->tooltip('View Product Gallery')
                            )
                            ->columnSpanFull(),
                            
                        Forms\Components\Grid::make()
                            ->schema([
                                Forms\Components\Placeholder::make('current_images')
                                    ->label('Current Images')
                                    ->content(function (Get $get) {
                                        $productId = $get('product_id');
                                        if (!$productId) return '0/5';
                                        
                                        $count = ProductImage::where('product_id', $productId)->count();
                                        return "{$count}/5";
                                    })
                                    ->columnSpan(1),
                                    
                                Forms\Components\Placeholder::make('can_add')
                                    ->label('Can Add')
                                    ->content(function (Get $get) {
                                        $productId = $get('product_id');
                                        if (!$productId) return 'Up to 5';
                                        
                                        $count = ProductImage::where('product_id', $productId)->count();
                                        $remaining = 5 - $count;
                                        return "{$remaining} image(s)";
                                    })
                                    ->columnSpan(1),
                            ])
                            ->columns(2),
                    ])
                    ->collapsible()
                    ->columnSpanFull(),
                
                // Multiple Images Upload Section
                Forms\Components\Section::make('Upload Multiple Images')
                    ->description('Add 1-5 gallery images at once')
                    ->schema([
                        // SIMPLE REPEATER WITHOUT RELATIONSHIP
                        Forms\Components\Repeater::make('images')
                            ->label('Gallery Images')
                            ->schema([
                                Forms\Components\Grid::make()
                                    ->schema([
                                        Forms\Components\FileUpload::make('image_path')
                                            ->label('Image')
                                            ->image()
                                            ->directory('products/gallery')
                                            ->required()
                                            ->maxSize(2048)
                                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                                            ->helperText('Max 2MB each')
                                            ->imagePreviewHeight('150')
                                            ->panelAspectRatio('16:9')
                                            ->columnSpan(3),
                                            
                                        Forms\Components\Group::make()
                                            ->schema([
                                                Forms\Components\TextInput::make('alt_text')
                                                    ->label('Alt Text')
                                                    ->maxLength(255)
                                                    ->placeholder('e.g., Front view, Back view')
                                                    ->helperText('For SEO & accessibility')
                                                    ->required(),
                                                    
                                                Forms\Components\Toggle::make('is_main')
                                                    ->label('Set as Main Image')
                                                    ->helperText('Primary image for product')
                                                    ->default(false),
                                                    
                                                Forms\Components\TextInput::make('sort_order')
                                                    ->label('Sort Order')
                                                    ->numeric()
                                                    ->minValue(0)
                                                    ->maxValue(100)
                                                    ->default(0)
                                                    ->helperText('0 = first, 100 = last'),
                                            ])
                                            ->columnSpan(1),
                                    ])
                                    ->columns(4),
                            ])
                            ->columns(1)
                            ->defaultItems(1)
                            ->createItemButtonLabel('+ Add Another Image')
                            ->addActionLabel('Add Another Image')
                            ->deleteAction(
                                fn (\Filament\Forms\Components\Actions\Action $action) => $action
                                    ->label('Remove Image')
                                    ->icon('heroicon-o-trash')
                                    ->color('danger')
                            )
                            ->columnSpanFull()
                            ->helperText(function (Get $get) {
                                $productId = $get('product_id');
                                if (!$productId) {
                                    return '⚠️ Please select a product first';
                                }
                                
                                $count = ProductImage::where('product_id', $productId)->count();
                                $remaining = 5 - $count;
                                
                                if ($remaining <= 0) {
                                    return '❌ This product already has maximum 5 gallery images';
                                }
                                
                                $itemsCount = count($get('images') ?? []);
                                if ($itemsCount > $remaining) {
                                    return "⚠️ You're trying to add {$itemsCount} images but only {$remaining} slots available";
                                }
                                
                                return "📷 You can add up to {$remaining} more image(s). Recommended: 2-5 total images per product.";
                            })
                            ->maxItems(function (Get $get) {
                                $productId = $get('product_id');
                                if (!$productId) return 5;
                                
                                $count = ProductImage::where('product_id', $productId)->count();
                                return max(0, 5 - $count);
                            })
                            ->minItems(1)
                            ->rules([
                                // Validate total images per product
                                function (Get $get) {
                                    return function ($attribute, $value, $fail) use ($get) {
                                        $productId = $get('product_id');
                                        if (!$productId) {
                                            $fail('Please select a product first.');
                                            return;
                                        }
                                        
                                        $newCount = count($value);
                                        $existingCount = ProductImage::where('product_id', $productId)->count();
                                        $total = $existingCount + $newCount;
                                        
                                        if ($total > 5) {
                                            $canAdd = 5 - $existingCount;
                                            $fail("This product already has {$existingCount} image(s). You can only add {$canAdd} more image(s).");
                                        }
                                    };
                                }
                            ]),
                    ])
                    ->collapsible()
                    ->columnSpanFull()
                    ->hidden(fn (Get $get): bool => !$get('product_id')),
                    
                // Hidden fields for state management
                Forms\Components\Hidden::make('remaining_slots')
                    ->default(5),
                Forms\Components\Hidden::make('existing_count')
                    ->default(0),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('image_path')
                    ->square()
                    ->size(60)
                    ->grow(false),
                    
                Tables\Columns\TextColumn::make('product.name')
                    ->label('Product')
                    ->searchable()
                    ->sortable()
                    ->limit(30)
                    ->url(fn (ProductImage $record): string => 
                        ProductResource::getUrl('edit', ['record' => $record->product_id]))
                    ->color('primary')
                    ->weight('bold')
                    ->tooltip('Click to edit product'),
                    
                Tables\Columns\TextColumn::make('product_id')
                    ->label('Product ID')
                    ->numeric()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                    
                Tables\Columns\TextColumn::make('alt_text')
                    ->searchable()
                    ->limit(30)
                    ->placeholder('No alt text'),
                    
                Tables\Columns\IconColumn::make('is_main')
                    ->boolean()
                    ->label('Main')
                    ->trueIcon('heroicon-o-star')
                    ->falseIcon('heroicon-o-star')
                    ->trueColor('warning')
                    ->falseColor('gray')
                    ->tooltip('Main product image'),
                    
                Tables\Columns\TextColumn::make('sort_order')
                    ->numeric()
                    ->sortable()
                    ->alignCenter()
                    ->toggleable(),
                    
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('product')
                    ->relationship('product', 'name')
                    ->searchable()
                    ->preload()
                    ->label('Filter by Product'),
                    
                Tables\Filters\TernaryFilter::make('is_main')
                    ->label('Main Images Only')
                    ->placeholder('All images')
                    ->trueLabel('Only main images')
                    ->falseLabel('Only non-main images'),
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->icon('heroicon-o-pencil')
                    ->color('primary'),
                    
                Tables\Actions\DeleteAction::make()
                    ->icon('heroicon-o-trash')
                    ->color('danger'),
                    
                Tables\Actions\Action::make('setAsMain')
                    ->label('Set as Main')
                    ->icon('heroicon-o-star')
                    ->color('warning')
                    ->action(function (ProductImage $record) {
                        DB::transaction(function () use ($record) {
                            // Reset all main images for this product
                            ProductImage::where('product_id', $record->product_id)
                                ->update(['is_main' => false]);
                                
                            // Set this as main
                            $record->update(['is_main' => true]);
                        });
                        
                        Notification::make()
                            ->title('Main Image Updated')
                            ->body("{$record->alt_text} is now the main image")
                            ->success()
                            ->send();
                    })
                    ->hidden(fn (ProductImage $record): bool => $record->is_main)
                    ->requiresConfirmation(),
                    
                Tables\Actions\Action::make('quickAddMore')
                    ->label('Add More')
                    ->icon('heroicon-o-plus-circle')
                    ->color('success')
                    ->url(fn (ProductImage $record): string => 
                        ProductImageResource::getUrl('create', ['product_id' => $record->product_id]))
                    ->openUrlInNewTab()
                    ->visible(fn (ProductImage $record): bool => 
                        ProductImage::where('product_id', $record->product_id)->count() < 5),
                    
                Tables\Actions\Action::make('viewProduct')
                    ->label('View Product')
                    ->icon('heroicon-o-arrow-right')
                    ->url(fn (ProductImage $record): string => 
                        ProductResource::getUrl('edit', ['record' => $record->product_id]) . '?activeTab=2')
                    ->color('gray')
                    ->openUrlInNewTab(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()
                        ->requiresConfirmation(),
                ]),
            ])
            ->defaultSort('product_id', 'desc')
            ->defaultSort('sort_order', 'asc')
            ->reorderable('sort_order')
            ->recordUrl(
                fn (ProductImage $record): string => 
                    ProductImageResource::getUrl('edit', ['record' => $record])
            );
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProductImages::route('/'),
            'create' => Pages\CreateProductImage::route('/create'),
            'edit' => Pages\EditProductImage::route('/{record}/edit'),
        ];
    }
    
    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }
    
    public static function getNavigationBadgeColor(): ?string
    {
        $totalImages = static::getModel()::count();
        $products = Product::has('images')->count();
        $avgImages = $products > 0 ? $totalImages / $products : 0;
        
        if ($avgImages >= 4) return 'success';
        if ($avgImages >= 2) return 'warning';
        return 'danger';
    }
    
    public static function getModelLabel(): string
    {
        return 'Gallery Image';
    }
    
    public static function getPluralModelLabel(): string
    {
        return 'Gallery Images';
    }
}