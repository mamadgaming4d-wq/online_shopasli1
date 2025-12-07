<?php

namespace App\Filament\Resources\Users\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use function Filament\Support\get_model_label;
use Filament\Tables\Columns\ImageColumn;

class UsersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                    ImageColumn::make('pic')
                        ->label('عکس')
                        ->circular()
                        ->size(40),
                TextColumn::make('admin')
                    ->label('مدیر')
                    ->searchable(),
                TextColumn::make('staff')
                    ->label('همکار')
                    ->searchable(),
                TextColumn::make('instructor')
                    ->label('فروشنده')
                    ->searchable(),
                TextColumn::make('name')
                    ->label('نام')
                    ->searchable(),
                TextColumn::make('username')
                    ->label('نام کاربری')
                    ->searchable(),
                TextColumn::make('email')
                    ->label('ایمیل')
                    ->searchable(),
                TextColumn::make('mobile')
                    ->label('مبایل')
                    ->searchable(),
                TextColumn::make('email_verified_at')
                    ->label('تایید ایمیل')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('status')
                    ->label('وضعیت')
                    ->searchable(),
                TextColumn::make('verify')
                    ->label('تایید')
                    ->searchable(),
                TextColumn::make('wallet')
                    ->label('کیف پول')
                    ->searchable(),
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
                //
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
