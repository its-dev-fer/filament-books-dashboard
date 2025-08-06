<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BookResource\Pages;
use App\Models\Book;
use Carbon\Carbon;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class BookResource extends Resource
{
    protected static ?string $model = Book::class;

    protected static ?string $navigationIcon = 'heroicon-o-book-open';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('title')->required(),
                TextInput::make('author')->required(),
                DatePicker::make('published_at'),
                Toggle::make('is_favorite')->default(false)
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')->sortable()->searchable()->label("Title"),
                TextColumn::make('author')->sortable()->searchable()->label("Author"),
                TextColumn::make('published_at')->label("Published date")->formatStateUsing(fn (Book $book) => Carbon::parse($book->published_at)->format('Y-m-d')),
                TextColumn::make('is_favorite')->label("Is Favorite?")->formatStateUsing(fn (bool $state) => $state ? 'Yes': 'No'),
                TextColumn::make('age')->label("Age")->state(fn (Book $book) => Carbon::parse($book->published_at)->diffForHumans(now())),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Action::make('toggleIsFavorite')
                    ->label(fn (Book $book) => $book->is_favorite ? 'Remove from favorite' : 'Mark as favorite')
                    ->color(fn (Book $book) => $book->is_favorite ? 'danger' : 'success')
                    ->action(function(Book $book){
                        $book->update([
                            'is_favorite' => !$book->is_favorite
                        ]);
                    }),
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
            'index' => Pages\ListBooks::route('/'),
            'create' => Pages\CreateBook::route('/create'),
            'view' => Pages\ViewBook::route('/{record}'),
            'edit' => Pages\EditBook::route('/{record}/edit'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }
}
