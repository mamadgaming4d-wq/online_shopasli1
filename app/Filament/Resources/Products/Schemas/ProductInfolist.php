<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\ImageColumn;
class ProductInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                ImageColumn::make('pic')
                    ->label('عکس محصول')
                    ->defaultImageUrl('/images/no-profile.png')
                    ->width(250)
                    ->circular(),
//                TextEntry::make('pic')
//                    ->label('عکس محصول')
//                    ->placeholder('-')
//                    ->columnSpanFull(),
                TextEntry::make('title')
                    ->label('عنوان محصول'),
                TextEntry::make('link')
                    ->label('لینک محصول'),
                TextEntry::make('SKU')
                    ->label('sku'),
                TextEntry::make('count')
                    ->label('تعداد محصول'),
                TextEntry::make('weight')
                    ->label('وزن محصول'),
                TextEntry::make('material')
                    ->label('متریال محصول'),
                TextEntry::make('price')
                    ->label('قیمت محصول'),
                TextEntry::make('discount_price')
                    ->label('قیمت تخفیف خورده محصول'),
                TextEntry::make('description')
                    ->label('توضیحات محصول'),
                TextEntry::make('detail')
                    ->label('جزئیات کامل محصول'),
                TextEntry::make('status')
                    ->label('وضعیت محصول'),
                TextEntry::make('created_at')
                    ->dateTime(),
                TextEntry::make('updated_at')
                    ->dateTime(),
            ]);
    }
}
