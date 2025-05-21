# OdooSelect Component

A custom Filament form component that extends the Select component to add an Odoo-like "Search More" option. When this option is selected, it opens a modal with a table listing that allows users to search for and select items (either single or multiple values).

## Features

- Extends Filament's Select component
- Adds a "Search More..." option at the end of the dropdown
- Opens a modal with a table for searching and selecting records
- Supports both single and multiple selections
- Customizable table columns and query

## Installation

The component is already installed in your application.

## Usage

```php
use App\Filament\Forms\Components\OdooSelect;

// Basic usage
OdooSelect::make('user_id')
    ->label('User')
    ->options(User::all()->pluck('name', 'id'))
    ->searchMore()
    ->tableModalHeading('Select User')
    ->tableColumns([
        ['key' => 'id', 'label' => 'ID'],
        ['key' => 'name', 'label' => 'Name'],
        ['key' => 'email', 'label' => 'Email'],
    ]);

// Multiple selection
OdooSelect::make('user_ids')
    ->label('Users')
    ->options(User::all()->pluck('name', 'id'))
    ->multiple()
    ->searchMore()
    ->tableModalHeading('Select Users')
    ->tableColumns([
        ['key' => 'id', 'label' => 'ID'],
        ['key' => 'name', 'label' => 'Name'],
        ['key' => 'email', 'label' => 'Email'],
    ]);

// Using with relationships
OdooSelect::make('customer_id')
    ->label('Customer')
    ->relationship('customer', 'name')
    ->searchMore()
    ->tableModalHeading('Select Customer')
    ->tableColumns([
        ['key' => 'id', 'label' => 'ID'],
        ['key' => 'name', 'label' => 'Name'],
        ['key' => 'email', 'label' => 'Email'],
    ])
    ->modifyTableQueryUsing(function ($query) {
        return $query->where('active', true);
    });
