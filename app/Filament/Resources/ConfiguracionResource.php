<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ConfiguracionResource\Pages;
use App\Models\Configuracion;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ConfiguracionResource extends Resource
{
    protected static ?string $model = Configuracion::class;

    protected static bool $shouldRegisterNavigation = false;

    // Icono y nombre en el menú lateral
    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';
    protected static ?string $navigationLabel = 'Ajustes (WhatsApp)';
    protected static ?string $modelLabel = 'Configuración';
    protected static ?string $pluralModelLabel = 'Configuraciones';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('clave')
                    ->label('Variable del Sistema')
                    ->default('whatsapp_fijo')
                    ->required()
                    ->maxLength(255)
                    ->disabled() // Evita que el gerente la borre por accidente
                    ->dehydrated(), // Permite que se guarde aunque esté deshabilitado
                
                Forms\Components\TextInput::make('valor')
                    ->label('Número de WhatsApp (con código de país)')
                    ->placeholder('Ej: +584140000000')
                    ->required()
                    ->maxLength(255),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('clave')
                    ->label('Variable')
                    ->searchable(),
                    
                Tables\Columns\TextColumn::make('valor')
                    ->label('Valor Actual')
                    ->searchable(),
                    
                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Última actualización')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                // No permitimos borrar configuraciones en masa por seguridad
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListConfiguracions::route('/'),
            'create' => Pages\CreateConfiguracion::route('/create'),
            'edit' => Pages\EditConfiguracion::route('/{record}/edit'),
        ];
    }
}