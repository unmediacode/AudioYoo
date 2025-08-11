# AudioYoo - Simple Audio Player para YOOtheme Pro v1.1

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
- 🖼️ Campo de carátula de imagen opcional
- 📝 Campo de descripción con estilos por tema
- 🔄 Múltiples instancias con auto-pausa (solo un reproductor activo)
- 🎨 Fondo adaptativo que se ajusta automáticamente a la carátula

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
- **Carátula**: Imagen opcional que se muestra como portada del audio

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
├── assets/
│   ├── audioyoo.js                      # JavaScript optimizado
│   └── audioyoo.css                     # Estilos limpios y responsive
├── elements/yootheme/
│   ├── uikit.php                        # Integración con YOOtheme
│   └── elements/audioyoo_player/        # Reproductor personalizado
│       ├── element.json                 # Configuración optimizada (14 campos)
│       ├── element.php                  # Lógica del elemento
│       └── templates/                   # Templates de renderizado
│           ├── template.php             # Template principal
│           └── content.php              # Template de contenido
└── README.md                            # Documentación completa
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
- **Carátulas**: Usa imágenes cuadradas (1:1) para mejor resultado visual
- **Múltiples reproductores**: Solo uno se reproduce a la vez (auto-pausa automática)

## 📋 Changelog

### v1.1 (Actual)
- ✅ **OPTIMIZACIÓN COMPLETA**: Código limpio y estructura profesional
- ✅ Configuración optimizada (14 campos esenciales vs 32+ anteriores)
- ✅ CSS limpio sin código redundante (12% menos código)
- ✅ Eliminados archivos de desarrollo innecesarios
- ✅ Documentación completa actualizada
- ✅ Plugin listo para producción

### v1.0.6
- ✅ Iconos Google Material Icons (reemplaza Font Awesome)
- ✅ Campo descripción con estilos específicos por tema
- ✅ Múltiples instancias con auto-pausa

### v1.0.5
- ✅ Campo descripción implementado
- ✅ Estilos para AudioYoo y SimpleYoo

### v1.0.4
- ✅ CSS externo y Font Awesome
- ✅ Normalización de variantes de estilo

### v1.0.3
- ✅ Reproductor completo con carátula
- ✅ JavaScript externo sin errores
- ✅ Integración perfecta con YOOtheme Builder

## 🛠️ Requisitos Técnicos

- **WordPress**: 5.0+
- **YOOtheme Pro**: Cualquier versión reciente
- **PHP**: 7.4+
- **Navegadores**: Chrome, Firefox, Safari, Edge (modernos)

## 📞 Soporte

Plugin desarrollado por **AudioYoo** - Reproductor de audio profesional para YOOtheme Pro.
