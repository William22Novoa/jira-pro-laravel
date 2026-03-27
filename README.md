# JIRA Pro Laravel

Sistema de gestión de pedidos desarrollado con Laravel 10.

## Características

- Gestión completa de pedidos (CRUD)
- Estados de pedido: Pendiente, En ruta, Entregadas, Cancelado
- Sumatoria automática por estado
- Edición rápida de estados desde la tabla
- Zona horaria configurada para Colombia (America/Bogota)
- Interfaz responsive con Tailwind CSS

## Requisitos

- PHP 8.1+
- Composer
- Node.js & NPM
- Docker & Docker Compose (opcional)

## Instalación

1. Clona el repositorio:
```bash
git clone https://github.com/tu-usuario/jira-pro-laravel.git
cd jira-pro-laravel
```

2. Instala las dependencias de PHP:
```bash
composer install
```

3. Instala las dependencias de JavaScript:
```bash
npm install
```

4. Copia el archivo de configuración:
```bash
cp .env.example .env
```

5. Genera la clave de aplicación:
```bash
php artisan key:generate
```

6. Ejecuta las migraciones:
```bash
php artisan migrate
```

7. Construye los assets:
```bash
npm run build
```

## Uso con Docker (Opcional)

```bash
docker-compose up -d
docker-compose exec app php artisan migrate
```

## Funcionalidades

- **Crear pedidos**: Formulario para crear nuevos pedidos con cliente y cantidad
- **Listar pedidos**: Tabla con todos los pedidos y sumatoria por estado
- **Ver pedido**: Detalles completos de un pedido individual
- **Editar pedido**: Modificación completa de pedidos
- **Cambiar estado**: Edición rápida del estado desde la tabla principal
- **Eliminar pedidos**: Borrado de pedidos con confirmación

## Tecnologías utilizadas

- Laravel 10
- MySQL
- Tailwind CSS
- Docker
- Vite

## Contribución

1. Fork el proyecto
2. Crea una rama para tu feature (`git checkout -b feature/nueva-funcionalidad`)
3. Commit tus cambios (`git commit -am 'Agrega nueva funcionalidad'`)
4. Push a la rama (`git push origin feature/nueva-funcionalidad`)
5. Abre un Pull Request

## Licencia

Este proyecto está bajo la Licencia MIT.

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework. You can also check out [Laravel Learn](https://laravel.com/learn), where you will be guided through building a modern Laravel application.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
