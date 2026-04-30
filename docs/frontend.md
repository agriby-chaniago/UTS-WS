# ElderGrove Frontend Guide

This document describes the ElderGrove frontend tokens, component APIs, microcopy rules, and implementation notes.

## Design Tokens

- Colors:
    - primary: #778873
    - accent: #A1BC98
    - surface: #D2DCB6
    - background: #F1F3E0
    - text: #333333
    - white: #FFFFFF

- Border radius:
    - md: 8px
    - lg: 12px

- Transition duration: 150ms, 200ms, 250ms
- z-index: 10 (base), 50 (dropdown), 100 (modal)

## Typography

- Font: Poppins (imported in `resources/css/app.css`)
- Base: `leading-relaxed`, `text-sm` for body, `text-lg`/`text-xl` for headings

## Microcopy Rules (Bahasa Indonesia)

- Use consistent terms:
    - Koleksi (Data)
    - Tambah Koleksi
    - Daftar Koleksi
    - Telusuri Koleksi
    - Pembaca / Pengguna
    - Beranda
- Avoid: "Submit", "Error", "Invalid"
- Examples:
    - "Koleksi berhasil disimpan."
    - "Belum ada koleksi yang tersedia."
    - "Silakan telusuri koleksi yang tersedia."

## Components

- `x-button`:
    - props: `variant` (primary, secondary, danger), `type`
    - usage: `<x-button variant="primary">Tambah Koleksi</x-button>`

- `x-card`:
    - simple wrapper with `bg-surface rounded-lg p-4`

- `x-input`:
    - props: `label`, `name`, `placeholder`, `error`

## Pages

- `Beranda` (home): overview and featured collections
- `Koleksi`: grid/list of collections with prominent search
- `Chat`: Livewire `ChatPanel` inside `x-card` with friendly microcopy

## Accessibility

- Focus states: `focus:ring-2 focus:ring-accent`
- Keyboard: Enter to submit, Esc to close modals
- Ensure `aria-*` where appropriate

## Build & Run (local)

```bash
npm install
npm run dev
php artisan serve
```

## Screenshot checklist for report

- Beranda (desktop)
- Daftar Koleksi (desktop + mobile)
- Tambah Koleksi modal
- Chat view (desktop)
