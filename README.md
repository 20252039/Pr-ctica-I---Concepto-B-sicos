[![Review Assignment Due Date](https://classroom.github.com/assets/deadline-readme-button-22041afd0340ce965d47ae6ef1cefeee28c7c493a6346c4f15d667ab976d596c.svg)](https://classroom.github.com/a/s5SysnJE)
[![Open in Codespaces](https://classroom.github.com/assets/launch-codespace-2972f46106e565e64193e422d61a12cf1da4916b45550586e14ef0a7c637dd04.svg)](https://classroom.github.com/open-in-codespaces?assignment_repo_id=22364960)
# 🧪 PHP Exercises - Testing Environment

Este es un entorno de desarrollo completo para ejercicios PHP con tests automáticos, configurado con GitHub Codespaces y devcontainer.

> ## ⚠️ **ESTUDIANTES: LEAN PRIMERO** → [INSTRUCCIONES_ESTUDIANTES.md](INSTRUCCIONES_ESTUDIANTES.md)
>
> **Antes de empezar**, lee el archivo de instrucciones para evitar errores comunes que harán que tus entregas NO sean calificadas.

## Entorno Local

Para ejecutar este entorno localmente:

- Primero asegúrate de tener **Docker**.
- Visual Studio Code con la extensión Remote - Containers instalada.
- Luego, abre este proyecto en VS Code y selecciona "Reopen in Container".

## 🚀 Características

- **PHP 8.2** con extensiones completas
- **PHPUnit** para testing automático
- **Composer** para gestión de dependencias
- **Análisis estático** con PHPStan
- **Code Sniffer** para estándares de código
- **Hot-reload** con servidor de desarrollo
- **Extensiones de VS Code** preconfiguradas
- **Interfaz web** para ver resultados

## 📁 Estructura del Proyecto

```
Servidor/
├── .devcontainer/          # Configuración del devcontainer
├── exercises/              # 📝 Realizar ejercicios aquí
├── tasks/                  # 📝 Requerimientos de ejercicios (con sistema de puntuación)
│   ├── GRADING-SYSTEM.md  # 📊 Sistema de calificación (100 puntos totales)
│   ├── ejercicio-0-calculator.md (15 pts)
│   ├── ejercicio-1-identificacion-tipos.md (10 pts)
│   ├── ejercicio-2-verificacion-tipos.md (20 pts)
│   ├── ejercicio-3-conversion-tipos.md (20 pts)
│   ├── ejercicio-4-arrays-mixtos.md (10 pts)
│   ├── ejercicio-5-isset-empty.md (15 pts)
│   ├── ejercicio-6-comparaciones.md (15 pts)
│   └── ejercicio-7-debugging.md (10 pts)
├── tests/                  # 🧪 Tests automáticos (tests independientes)
├── public/                 # 🌐 Archivos web públicos
├── vendor/                 # 📦 Dependencias de Composer
├── phpunit.xml             # ⚙️ Configuración de PHPUnit
├── composer.json           # 📋 Dependencias del proyecto
└── README.md               # 📚 Este archivo
```

## 🏃‍♂️ Inicio Rápido

### 1. Comenzar con los Ejercicios

Los ejercicios están divididos en 8 partes independientes. Lee las instrucciones en `tasks/`:

```bash
# Ver lista de ejercicios
ls tasks/ejercicio-*.md

# Leer instrucciones del primer ejercicio
cat tasks/ejercicio-0-calculator.md
```

**📊 Puntuación**: Cada ejercicio vale entre 10-20 puntos. Total: **100 puntos**.

Ver detalles: [tasks/GRADING-SYSTEM.md](tasks/GRADING-SYSTEM.md)

### 2. Comandos Útiles

```bash
# ⚠️ ANTES DE HACER COMMIT - Verificar que todo esté correcto
composer verify

# Ejecutar todos los tests
composer test

# Ejecutar test de un ejercicio específico
./vendor/bin/phpunit tests/CalculatorTest.php
./vendor/bin/phpunit tests/TypeIdentifierTest.php

# Ejecutar tests con detalles
composer test-watch

# Análisis estático del código
composer analyze

# Verificar estilo de código PSR-12
composer style-check

# Corregir estilo automáticamente
composer style-fix

# Iniciar servidor de desarrollo en puerto 8000
composer serve
```

> **💡 Tip**: Ejecuta `composer verify` antes de hacer commit/push para asegurarte de que tus archivos serán calificados correctamente en GitHub Classroom.

### 3. Lista de Ejercicios Disponibles

| #   | Ejercicio               | Puntos | Comando para ejecutar test                             |
| --- | ----------------------- | ------ | ------------------------------------------------------ |
| 0   | Calculadora Básica      | 15 pts | `./vendor/bin/phpunit tests/CalculatorTest.php`        |
| 1   | Identificación de Tipos | 10 pts | `./vendor/bin/phpunit tests/TypeIdentifierTest.php`    |
| 2   | Verificación de Tipos   | 20 pts | `./vendor/bin/phpunit tests/TypeCheckerTest.php`       |
| 3   | Conversión de Tipos     | 20 pts | `./vendor/bin/phpunit tests/TypeConverterTest.php`     |
| 4   | Arrays Mixtos           | 10 pts | `./vendor/bin/phpunit tests/MixedArrayCreatorTest.php` |
| 5   | isset/empty             | 10 pts | `./vendor/bin/phpunit tests/StateCheckerTest.php`      |
| 6   | Comparaciones           | 10 pts | `./vendor/bin/phpunit tests/ComparatorTest.php`        |
| 7   | Debugging               | 5 pts  | `./vendor/bin/phpunit tests/DebuggerTest.php`          |

**Total: 100 puntos** 🎯

## 🌐 Interfaz Web

Una vez iniciado el codespace, puedes acceder a:

- **http://localhost:8000** - Página principal del proyecto
- **http://localhost:8000/test-results.php** - Resultados de tests en tiempo real
- **http://localhost:8000/phpinfo.php** - Información de PHP

## 🔧 Extensiones Incluidas

### PHP Development

- **Intelephense** - IntelliSense avanzado para PHP
- **PHP Debug** - Debugging con Xdebug
- **PHPTools** - Herramientas completas de PHP
- **PHP Sniffer** - Verificación de estándares de código
- **PHPUnit** - Integración con tests

### Development Tools

- **Live Server** - Hot-reload para desarrollo web
- **Prettier** - Formateo de código
- **Test Explorer** - Vista de tests en el sidebar

### GitHub Integration

- **GitHub Pull Requests** - Gestión de PRs
- **GitHub Copilot** - Asistente de código IA

## 📊 Testing Workflow

### Sistema de Calificación (100 puntos totales)

Este proyecto está dividido en **8 ejercicios independientes**:

| Ejercicio | Puntos | Descripción                                       |
| --------- | ------ | ------------------------------------------------- |
| 0         | 15 pts | Calculadora Básica (OOP, operaciones aritméticas) |
| 1         | 10 pts | Identificación de Tipos (gettype)                 |
| 2         | 20 pts | Verificación de Tipos (is_bool, is_int, etc.)     |
| 3         | 20 pts | Conversión de Tipos (type casting)                |
| 4         | 10 pts | Arrays Mixtos                                     |
| 5         | 10 pts | Verificación de Estado (isset/empty)              |
| 6         | 10 pts | Comparaciones (== vs ===)                         |
| 7         | 5 pts  | Debugging (var_dump)                              |

📋 **Ver detalles completos**: [tasks/GRADING-SYSTEM.md](tasks/GRADING-SYSTEM.md)

### Para Estudiantes:

1. Lee las instrucciones en `tasks/ejercicio-X-*.md`
2. Implementa tu código en `exercises/`
3. Ejecuta `composer test` para verificar
4. Verifica resultados en la interfaz web
5. **Obtén puntos parciales** por cada ejercicio completado

### Para Profesores:

- Cada ejercicio tiene su propio test independiente
- GitHub Classroom puede asignar puntos parciales automáticamente
- Los estudiantes pueden completar ejercicios en cualquier orden
- Sistema de calificación transparente (100 puntos totales)

## 🎯 Flujo de Corrección Automática

1. **Desarrollo**: Estudiante implementa en `exercises/`
2. **Testing**: Estudiante jecuta tests y verifica resultados
3. **Feedback**: Resultados visibles en tiempo real con resultados estimados.

## ⚙️ Configuración Avanzada

### Composer Scripts

- `test`: Ejecuta PHPUnit básico
- `test-watch`: PHPUnit con formato detallado
- `analyze`: PHPStan level 8
- `style-check`: PHP_CodeSniffer PSR-12
- `style-fix`: PHP_CodeBulkFixer automático
- `serve`: Servidor PHP en puerto 8000

## 🐛 Soluciones rápidas a problemas

### Tests no se ejecutan

```bash
composer install
composer dump-autoload
```

### Servidor no inicia

```bash
php -S localhost:8000 -t public
```

### Problemas de permisos

```bash
sudo chmod -R 755
```

## 📚 Recursos Adicionales

- [Documentación PHPUnit](https://phpunit.de/documentation.html)
- [PSR-12 Coding Standard](https://www.php-fig.org/psr/psr-12/)
- [PHPStan Documentation](https://phpstan.org/user-guide/getting-started)
- [Composer Documentation](https://getcomposer.org/doc/)

---

✨ **¡Listo para empezar a programar y probar en PHP!** ✨
