# Vendas Internas

Catálogo web de equipamentos à venda, com painel administrativo para gerir o estoque e acompanhar os interessados.

*Equipment sales catalog with an admin panel to manage listings and track purchase intents.*

![PHP](https://img.shields.io/badge/PHP_8.3-777BB4?style=flat-square&logo=php&logoColor=white)
![Laravel](https://img.shields.io/badge/Laravel_13-FF2D20?style=flat-square&logo=laravel&logoColor=white)
![Livewire](https://img.shields.io/badge/Livewire_4-4E56A6?style=flat-square&logo=livewire&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_4-06B6D4?style=flat-square&logo=tailwindcss&logoColor=white)

## Funcionalidades

**Área pública**
- Catálogo com busca por texto e filtro por categoria (componente Livewire `EquipmentCatalog`)
- Página de detalhe por *slug* com galeria de imagens
- Formulário de intenção de compra (`PurchaseIntentForm`)

**Painel admin** (`/admin`, protegido por middleware próprio)
- Login e logout de administrador
- Cadastro e edição de equipamentos, imagens e status: disponível, reservado, vendido, inativo
- Lista de intenções de compra com fluxo de status: nova → em análise → aprovada / recusada → concluída

## Modelo de dados

`Category` 1─N `Equipment` 1─N `EquipmentImage`
`Equipment` 1─N `PurchaseIntent`

## Como rodar

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate
composer run dev   # ou: php artisan serve + npm run dev
```
