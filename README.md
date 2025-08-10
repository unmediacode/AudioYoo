# AudioYoo - Simple Audio Player para YOOtheme Pro

Plugin de WordPress que añade un reproductor de audio personalizado y funcional para YOOtheme Pro.

## ✨ Características

- 🎵 Reproductor de audio HTML5 con controles personalizados
- 🎨 Integración completa con YOOtheme Builder
- 🎭 Múltiples temas visuales (Moderno, Minimalista, Clásico)
- 🔊 Controles de volumen y progreso interactivos
- 📱 Responsive y accesible
- 🎧 Compatible con MP3, WAV, OGG
- ⚡ JavaScript optimizado sin conflictos

## 📦 Instalación

1. **Sube por FTP**: Copia la carpeta `simple_audio_player` completa a `/wp-content/plugins/`
2. **Activa el plugin**: Ve al panel de WordPress → Plugins → Activar "Simple Audio Player"
3. **Usa en YOOtheme**: Busca "AudioYoo Custom Player" en YOOtheme Builder

## ⚙️ Configuración

En YOOtheme Builder puedes configurar:

### Contenido
- **Título**: Texto que aparece sobre el reproductor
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
- **Tema**: Moderno (gradiente), Minimalista (blanco) o Clásico (oscuro)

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
│   └── elements/simple_audio_custom/    # Reproductor personalizado
│       ├── element.json                 # Configuración del elemento
│       ├── element.php                  # Lógica del elemento
│       ├── images/                      # Iconos SVG
│       └── templates/                   # Templates de renderizado
```

## Personalización

### Temas Incluidos
- **Moderno**: Fondo con gradiente azul/púrpura
- **Minimalista**: Diseño limpio con fondo blanco
- **Clásico**: Estilo oscuro profesional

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
