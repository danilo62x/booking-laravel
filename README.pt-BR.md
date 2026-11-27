# Agendamento / Laravel

[Read in English](./README.md)

[![License: MIT](https://img.shields.io/badge/License-MIT-blue.svg)](./LICENSE) ![Free](https://img.shields.io/badge/price-free-brightgreen)

App de agendamento (clínicas, salões, consultórios) em Laravel 11 + Tailwind: site público com serviços, wizard de agendamento (serviço → profissional → data/horário → dados → confirmação), meus agendamentos, e painel admin com dashboard, agenda (dia/semana), gestão de serviços, profissionais e clientes. i18n pt-BR/en/es, PWA, dark mode.

## Destaques

- Wizard de agendamento (serviço, profissional, data/horário)
- Geração de horários por agenda e duração do serviço
- Meus agendamentos: remarcar e cancelar
- Agenda dia/semana + dashboard com gráficos
- i18n pt-BR/en/es, PWA, dark mode

## Telas em destaque

- Home: Serviços e profissionais
- Agendar: Wizard com calendário e slots
- Agenda: Visão dia/semana
- Dashboard: KPIs e gráficos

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

- `admin@agenda.com` / `demo123`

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

- React 19: https://github.com/danilo62x/booking-react
- Vue 3: https://github.com/danilo62x/booking-vue3
- Angular 19: https://github.com/danilo62x/booking-angular
- HTML estático: https://github.com/danilo62x/booking-html

Mais templates gratuitos (painéis admin, sistemas por segmento e apps Flutter): https://github.com/danilo62x?tab=repositories

## Licença

[MIT](./LICENSE), copyright 2026 Danilo Quinelato.
