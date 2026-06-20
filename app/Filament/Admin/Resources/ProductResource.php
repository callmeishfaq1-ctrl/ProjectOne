<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\ProductResource\Pages;
use App\Filament\Admin\Resources\ProductResource\RelationManagers;
use App\Models\Product;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;

    protected static ?string $navigationIcon = 'heroicon-o-shopping-bag';
    protected static ?string $navigationGroup = 'Shop Management';
    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Tabs::make('Product Details')
                    ->tabs([
                        Forms\Components\Tabs\Tab::make('Basic Information')
                            ->schema([
                                Forms\Components\TextInput::make('name')
                                    ->required()
                                    ->maxLength(255)
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(function ($state, $set) {
                                        $set('slug', Str::slug($state));
                                    }),
                                Forms\Components\TextInput::make('slug')
                                    ->required()
                                    ->maxLength(255)
                                    ->unique(ignoreRecord: true),
                                Forms\Components\Select::make('category_id')
                                    ->relationship('category', 'name')
                                    ->searchable()
                                    ->preload()
                                    ->required()
                                    ->createOptionForm([
                                        Forms\Components\TextInput::make('name')
                                            ->required(),
                                        Forms\Components\TextInput::make('slug')
                                            ->required(),
                                    ]),
                                    
                                // Main Product Image
                                Forms\Components\FileUpload::make('image')
                                    ->label('Main Product Image')
                                    ->image()
                                    ->directory('products/main')
                                    ->required()
                                    ->columnSpanFull()
                                    ->helperText('This will be the primary/featured image'),
                                    
                                Forms\Components\Textarea::make('description')
                                    ->columnSpanFull()
                                    ->rows(4),
                                Forms\Components\TextInput::make('sku')
                                    ->label('SKU')
                                    ->maxLength(100),
                            ])->columns(2),

                        Forms\Components\Tabs\Tab::make('Pricing & Inventory')
                            ->schema([
                                Forms\Components\TextInput::make('price')
                                    ->numeric()
                                    ->prefix('$')
                                    ->required(),
                                Forms\Components\TextInput::make('compare_price')
                                    ->label('Compare Price')
                                    ->numeric()
                                    ->prefix('$'),
                                Forms\Components\TextInput::make('cost')
                                    ->label('Cost Price')
                                    ->numeric()
                                    ->prefix('$'),
                                // FIXED: Changed from 'quantity' to 'stock_quantity'
                                Forms\Components\TextInput::make('stock_quantity')
                                    ->label('Stock Quantity')
                                    ->numeric()
                                    ->required()
                                    ->default(0),
                                Forms\Components\TextInput::make('brand')
                                    ->maxLength(100),
                            ])->columns(2),

                        Forms\Components\Tabs\Tab::make('Gallery Images')
                            ->schema([
                                Forms\Components\Section::make('Product Gallery')
                                    ->description('Add multiple images (2-5 recommended)')
                                    ->schema([
                                        Forms\Components\Repeater::make('images')
                                            ->relationship()
                                            ->reorderable()
                                            ->collapsible()
                                            ->cloneable()
                                            ->itemLabel(fn (array $state): ?string => 
                                                $state['alt_text'] ?? 'Gallery Image')
                                            ->schema([
                                                Forms\Components\FileUpload::make('image_path')
                                                    ->label('Image')
                                                    ->image()
                                                    ->directory('products/gallery')
                                                    ->required()
                                                    ->columnSpan(2),
                                                    
                                                Forms\Components\TextInput::make('alt_text')
                                                    ->label('Alt Text')
                                                    ->maxLength(255)
                                                    ->placeholder('e.g., Front view')
                                                    ->columnSpan(1),
                                                    
                                                Forms\Components\Toggle::make('is_main')
                                                    ->label('Main')
                                                    ->helperText('Primary image')
                                                    ->columnSpan(1),
                                                    
                                                Forms\Components\TextInput::make('sort_order')
                                                    ->label('Order')
                                                    ->numeric()
                                                    ->default(0)
                                                    ->columnSpan(1),
                                            ])
                                            ->columns(4)
                                            ->defaultItems(0)
                                            ->createItemButtonLabel('+ Add Image')
                                            ->addActionLabel('Add Another Image')
                                            ->deleteAction(
                                                fn (Forms\Components\Actions\Action $action) => $action
                                                    ->label('Remove Image')
                                                    ->icon('heroicon-o-trash')
                                                    ->color('danger')
                                            )
                                            ->maxItems(5)
                                            ->minItems(0)
                                            ->helperText('Click "+ Add Image" button to add gallery images')
                                            ->columnSpanFull()
                                    ])
                                    ->collapsible()
                                    ->columnSpanFull(),
                            ]),

                        Forms\Components\Tabs\Tab::make('Status & SEO')
                            ->schema([
                                Forms\Components\Toggle::make('is_active')
                                    ->label('Active')
                                    ->default(true),
                                Forms\Components\Toggle::make('is_featured')
                                    ->label('Featured'),
                                Forms\Components\Toggle::make('is_trending') // ADD THIS
                                    ->label('Trending')
                                    ->default(false),
                                Forms\Components\Toggle::make('in_stock') // ADD THIS
                                    ->label('In Stock')
                                    ->default(true),
                                Forms\Components\Select::make('status')
                                    ->options([
                                        'in_stock' => 'In Stock',
                                        'out_of_stock' => 'Out of Stock',
                                        'backorder' => 'Backorder',
                                    ])
                                    ->default('in_stock'),
                                Forms\Components\TextInput::make('meta_title')
                                    ->maxLength(255),
                                Forms\Components\Textarea::make('meta_description')
                                    ->maxLength(500)
                                    ->rows(3),
                            ])->columns(2),
                    ])->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('image')
                    ->square()
                    ->size(50)
                    ->label('Main Image'),
                    
                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->sortable(),
                    
                Tables\Columns\TextColumn::make('category.name')
                    ->sortable()
                    ->toggleable(),
                    
                Tables\Columns\TextColumn::make('images_count')
                    ->label('Gallery')
                    ->counts('images')
                    ->sortable()
                    ->color(function ($state) {
                        if ($state == 0) return 'danger';
                        if ($state >= 2 && $state <= 5) return 'success';
                        return 'warning';
                    })
                    ->icon(function ($state) {
                        if ($state == 0) return 'heroicon-o-photo';
                        if ($state >= 2 && $state <= 5) return 'heroicon-o-check-circle';
                        return 'heroicon-o-exclamation-circle';
                    })
                    ->tooltip(function ($state, $record) {
                        if ($state == 0) return 'No gallery images';
                        if ($state >= 2 && $state <= 5) return 'Perfect gallery size';
                        return 'Too many gallery images';
                    }),
                    
                Tables\Columns\TextColumn::make('price')
                    ->money('USD')
                    ->sortable(),
                    
                // FIXED: Changed from 'quantity' to 'stock_quantity'
                Tables\Columns\TextColumn::make('stock_quantity')
                    ->label('Stock')
                    ->sortable()
                    ->toggleable(),
                    
                Tables\Columns\IconColumn::make('is_active')
                    ->boolean()
                    ->toggleable(),
                    
                Tables\Columns\IconColumn::make('is_featured')
                    ->boolean()
                    ->toggleable(),
                    
                Tables\Columns\IconColumn::make('is_trending') // ADD THIS
                    ->label('Trending')
                    ->boolean()
                    ->toggleable(),
                    
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('category')
                    ->relationship('category', 'name'),
                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('Active'),
                Tables\Filters\TernaryFilter::make('is_featured')
                    ->label('Featured'),
                Tables\Filters\TernaryFilter::make('is_trending') // ADD THIS
                    ->label('Trending'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
                Tables\Actions\Action::make('gallery')
                    ->label('Gallery')
                    ->icon('heroicon-o-photo')
                    ->url(fn (Product $record): string => 
                        ProductResource::getUrl('edit', ['record' => $record]) . '?activeTab=2')
                    ->color('success'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProducts::route('/'),
            'create' => Pages\CreateProduct::route('/create'),
            'edit' => Pages\EditProduct::route('/{record}/edit'),
        ];
    }
}