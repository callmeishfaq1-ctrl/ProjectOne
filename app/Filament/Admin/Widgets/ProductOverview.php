<?php

namespace App\Filament\Admin\Widgets;

use App\Models\Product;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class ProductOverview extends BaseWidget
{
    protected static ?string $heading = 'Low Stock Products';
    protected int | string | array $columnSpan = 'full';
    
    public function table(Table $table): Table
    {
        return $table
            ->query(Product::query()->where('quantity', '<=', 10)->orderBy('quantity')->limit(10))
            ->columns([
                Tables\Columns\ImageColumn::make('image')
                    ->label('')
                    ->circular()
                    ->defaultImageUrl(url('/images/default-product.png')),
                    
                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->sortable()
                    ->limit(30),
                    
                Tables\Columns\TextColumn::make('category.name')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: false),
                    
                Tables\Columns\TextColumn::make('price')
                    ->money('USD')
                    ->sortable(),
                    
                Tables\Columns\TextColumn::make('quantity')
                    ->sortable()
                    ->color(fn (Product $record): string => $record->quantity <= 5 ? 'danger' : 'warning')
                    ->formatStateUsing(fn (Product $record): string => $record->quantity . ($record->quantity <= 5 ? ' (Low!)' : '')),
                    
                Tables\Columns\IconColumn::make('is_active')
                    ->boolean()
                    ->label('Active'),
                    
                Tables\Columns\IconColumn::make('is_featured')
                    ->boolean()
                    ->label('Featured'),
            ])
            ->actions([
                Tables\Actions\Action::make('view')
                    ->url(fn (Product $record): string => route('filament.admin.resources.products.edit', $record))
                    ->icon('heroicon-o-eye'),
                    
                Tables\Actions\Action::make('restock')
                    ->icon('heroicon-o-plus')
                    ->color('warning')
                    ->action(function (Product $record) {
                        $record->update(['quantity' => $record->quantity + 50]);
                    }),
            ])
            ->emptyStateHeading('All products are well stocked')
            ->emptyStateDescription('No products have low inventory.')
            ->emptyStateIcon('heroicon-o-check-circle');
    }
}