<?php

namespace App\Filament\Resources\Products\Tables;

use App\Models\Product;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\ReplicateAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\SelectColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\TextInputColumn;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use function Laravel\Prompts\select;
class ProductsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('pic')
                    ->label('عکس محصول')
                    ->defaultImageUrl('/images/no-profile.png')
                    ->width(150)
                    ->circular(),
                TextColumn::make('title')
                    ->label('عنوان محصول')
                    ->searchable(),
                TextColumn::make('link')
                    ->label('لینک محصول')
                    ->toggleable(isToggledHiddenByDefault: true)
            ->searchable(),
                TextColumn::make('SKU')
                    ->label('sku')
                    ->searchable(),
                TextInputColumn::make('count')
                    ->label('تعداد محصول')
                    ->searchable()
            ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('weight')
                    ->label('وزن محصول')
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->searchable(),
                TextColumn::make('material')
                    ->label('متریال محصول')
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->searchable(),
                TextColumn::make('price')
                    ->label('قیمت محصول')
                    ->suffix(' تومان ')
                    ->numeric()
                    ->searchable(),
                TextColumn::make('discount_price')
                    ->label('قیمت تخفیف خورده محصول')
                    ->suffix(' تومان ')
                    ->numeric()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->searchable(),
                TextColumn::make('description')
                    ->label('توضیحات محصول')
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->searchable(),
                TextColumn::make('detail')
                    ->label('جزئیات کامل محصول')
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->searchable(),
                SelectColumn::make('status')
                    ->label('وضعیت محصول')
                    ->placeholder('انتخاب وضعیت')
                    ->options([

                        '0' => 'ناموجود',
                        '1' => 'موجود در فروشگاه',
                        '2' => 'موجود در انبار',

                    ])
                    ->native(false)
                    ->searchableOptions(),





                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                TrashedFilter::make(),
//                TernaryFilter::make('status')
//               ->label('وضعیت محصول'),
                SelectFilter::make('status')
                    ->options([
                        '0' => 'ناموجود',
                        '1' => 'موجود در فروشگاه',
                        '2' => 'موجود در انبار',
                    ],FiltersLayout::AboveContent)
            ])
            ->recordActions([
                ActionGroup::make([
                    ViewAction::make(),
                    EditAction::make(),
                    DeleteAction::make(),
                    RestoreAction::make(),
                    ReplicateAction::make(),
                ])->button()->label('عملیات')
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                ]),
            ]);
    }
}
