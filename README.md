# AudioYoo - Simple Audio Player para YOOtheme Pro

Plugin de WordPress que añade un reproductor de audio personalizado y funcional para YOOtheme Pro.

## ✨ Características

- 🎵 Reproductor de audio HTML5 con controles personalizados
- 🎨 Integración completa con YOOtheme Builder
- 🎭 Dos variantes visuales (AudioYoo y SimpleYoo)
- 🔊 Controles de volumen y progreso interactivos
- 📱 Responsive y accesible
- 🎧 Compatible con MP3, WAV, OGG
- ⚡ JavaScript optimizado sin conflictos
- Ⓜ️ Iconos Google Material para Play/Pausa (sin dependencia de Font Awesome)

## 📦 Instalación

1. **Sube por FTP**: Copia la carpeta `simple_audio_player` completa a `/wp-content/plugins/`
2. **Activa el plugin**: Ve al panel de WordPress → Plugins → Activar "Simple Audio Player"
3. **Usa en YOOtheme**: Busca "Audio Player" en el grupo "AudioYoo" del YOOtheme Builder

## ⚙️ Configuración

En YOOtheme Builder puedes configurar:

### Contenido
- **Título**: Texto que aparece sobre el reproductor
- **Descripción**: Texto opcional que se muestra bajo el título
- **URL del Audio**: Enlace directo al archivo de audio
- **Mostrar Título**: Activar/desactivar visualización del título
- **Archivo de Audio**: URL directa al archivo (MP3, WAV, OGG)

### Pestaña Controles
- **Controles Personalizados**: Activa controles con diseño personalizado
- **Mostrar Progreso**: Barra de progreso interactiva
- **Mostrar Tiempo**: Tiempo actual y duración
- **Volumen Inicial**: Nivel de volumen por defecto (0.0 - 1.0)

### Pestaña Configuración
- **Mostrar Título**: Mostrar/ocultar el título
- **Reproducción Automática**: Iniciar automáticamente
- **Repetir**: Reproducir en bucle
- **Tema**: AudioYoo (moderno) o SimpleYoo (minimalista)

## Formatos Soportados

- **MP3** (recomendado - máxima compatibilidad)
- **WAV** (alta calidad)
- **OGG** (código abierto)

## Estructura del Plugin

```
simple_audio_player/
├── wp_simple_audio_player.php           # Plugin principal
├── elements/yootheme/
│   ├── uikit.php                        # Integración con YOOtheme
│   └── elements/audioyoo_player/        # Reproductor personalizado
│       ├── element.json                 # Configuración del elemento
│       ├── element.php                  # Lógica del elemento
│       ├── images/                      # Iconos SVG
│       └── templates/                   # Templates de renderizado
```

## Personalización

### Iconos
Este plugin usa **Google Material Icons** para los botones de reproducción/pausa. Se cargan automáticamente desde Google Fonts. No es necesario configurar Font Awesome.

### Temas Incluidos
- **AudioYoo (moderno)**: Fondo con gradiente azul/púrpura y controles completos
- **SimpleYoo (minimalista)**: Tarjeta blanca con botón central sobre la carátula

### CSS Personalizado
Puedes personalizar el reproductor desde:
- Campo CSS en la configuración avanzada del elemento
- CSS personalizado de tu tema
- Archivo CSS adicional

## Consejos de Uso

- **URLs de audio**: Usa URLs directas y accesibles públicamente
- **Rendimiento**: MP3 ofrece el mejor balance calidad/tamaño
- **Accesibilidad**: Siempre incluye un título descriptivo
- **CORS**: Asegúrate de que el servidor de audio permita acceso desde tu dominio
