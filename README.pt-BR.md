# Academia / Laravel

[Read in English](./README.md)

[![License: MIT](https://img.shields.io/badge/License-MIT-blue.svg)](./LICENSE) ![Free](https://img.shields.io/badge/price-free-brightgreen)

App de gestão de academia em Laravel 11 + Tailwind: site público (planos, modalidades) e área de gestão com dashboard (alunos ativos, check-ins, retenção), alunos e matrículas, grade de aulas, fichas de treino, check-in e financeiro (mensalidades). i18n pt-BR/en/es, PWA, dark mode.

## Destaques

- Alunos, planos e matrículas com status
- Grade semanal de aulas com lotação
- Fichas de treino e check-in de alunos
- Dashboard: ativos, check-ins, retenção
- i18n pt-BR/en/es, PWA, dark mode

## Telas em destaque

- Modalidades: Aulas e grade
- Alunos: Ficha e frequência
- Aulas: Grade semanal e lotação
- Dashboard: Ativos e retenção

## Stack

- Laravel 11
- PHP 8.2+
- Blade
- Alpine.js
- Tailwind CSS v4
- ApexCharts
- Vite

## Requisitos

- PHP 8.2 ou mais novo, com Composer
- Node.js 20 ou mais novo, com npm

## Como rodar

```bash
composer install
cp .env.example .env
php artisan key:generate
npm install
npm run build
php artisan serve
```

Não precisa de banco de dados: os dados de exemplo ficam em classes PHP e o login é simulado por middleware.

Durante o desenvolvimento, use `npm run dev` no lugar de `npm run build` para ter hot reload dos assets.

Conta de demonstração:

- `recepcao@academia.com` / `demo123`

## Estrutura do projeto

```
app/
├── Http/  Controllers, Middleware
├── Models/
├── Providers/
├── Support/
resources/  css/, js/, views/
routes/  console.php, web.php
```

## Outras tecnologias

Este template também existe em outras 4 tecnologias, com as mesmas telas e a mesma identidade visual. Todas são gratuitas:

- React 19: https://github.com/danilo62x/gym-react
- Vue 3: https://github.com/danilo62x/gym-vue3
- Angular 19: https://github.com/danilo62x/gym-angular
- HTML estático: https://github.com/danilo62x/gym-html

Mais templates gratuitos (painéis admin, sistemas por segmento e apps Flutter): https://github.com/danilo62x?tab=repositories

## Licença

[MIT](./LICENSE), copyright 2026 Danilo Quinelato.
