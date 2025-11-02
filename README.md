DAW-venta-pisos
Proyecto de sitio web de compraventa de pisos desarrollado con HTML5 semántico y CSS3 moderno.
📋 Estructura del Proyecto
Páginas HTML

Página principal (index.html)
Página con el formulario de registro como nuevo usuario (registro.html)
Página con el formulario de búsqueda (busqueda.html)
Página con el listado resultado de una búsqueda (resultado.html)
Página detalle anuncio (anuncio.html)
Página enviar mensaje (mensaje.html)
Página con error 404 (error404.html)
Página con error de que el usuario no está registrado (errorRegistro.html)
Página de respuesta mensaje enviado (respuestaMensaje.html)
Página solicitar folleto (solicitarFolleto.html)
Página respuesta folleto solicitado (respuestasolicitarFolleto.html)
Página mis mensajes (misMensajes.html)
Página usuario registrado (usuarioRegistrado.html)
Página index verificado (indexVerificado.html)


📄 Descripción de Páginas
Página Principal (index.html)
Página principal con una cabecera general la cual se ha hecho mediante un formulario para iniciar sesión y la foto del logo. Más abajo están los 5 anuncios separados por un section, los cuales llevan a la página anuncio.html, cada uno con los datos correspondientes.
Características:

Cabecera con logo y formulario de login
Navegación principal
Buscador rápido
Grid de anuncios destacados

Página con el formulario de registro como nuevo usuario (registro.html)
Registro de usuario mediante el cual hay un formulario para registrar un usuario y en siguientes versiones se pueda acceder a las páginas exclusivas para usuarios.
Características:

Formulario dividido en fieldsets semánticos:

Credenciales (usuario, email, contraseña)
Información personal (sexo, fecha de nacimiento)
Ubicación (ciudad, país)
Foto de perfil


Validación de campos requeridos

Página con el formulario de búsqueda (busqueda.html)
Página que tiene el formulario de búsqueda con todos los datos para acceder a la página de resultado.html mediante un botón y un formulario.
Características:

Búsqueda avanzada organizada en fieldsets:

Tipo de propiedad (alquiler/venta, tipo de vivienda)
Ubicación (ciudad, país)
Filtros adicionales (precio, fecha)


Botones de buscar y limpiar formulario

Página con el listado resultado de una búsqueda (resultado.html)
Página con el resultado de la búsqueda la cual está la cabecera general y los anuncios que han salido de la búsqueda, divididos en article con cada uno un enlace a su anuncio. Cada article tiene su información del piso usando listas de definición (dl, dt, dd).
Características:

Contador de resultados
Cards de resultados con:

Imagen destacada
Título enlazado
Información estructurada (fecha, ubicación, precio, tipo)
Descripción breve


Diseño responsive con Grid CSS

Página detalle anuncio (anuncio.html)
Página con toda la información del piso, desde una foto principal hasta todas las fotos que hay del piso. Tiene un botón para ir a mensaje.html desde donde se mandan los mensajes al vendedor.
Características:

Imagen principal destacada (figure)
Información detallada en listas de definición:

Datos generales (precio, fecha, ubicación)
Características (superficie, habitaciones, baños, planta, año)


Galería de fotos con figcaption
Botón de contacto al vendedor

Página enviar mensaje (mensaje.html)
Página con un formulario sencillo en el que se le manda mensajes al vendedor.
Características:

Formulario estructurado con:

Selector de tipo de mensaje
Área de texto para el mensaje (máx. 500 caracteres)


Botones de enviar y cancelar
Solo accesible para usuarios registrados

Página mis mensajes (misMensajes.html)
Página que muestra todos los mensajes recibidos y enviados del usuario en tablas organizadas.
Características:

Dos tablas separadas:

Mensajes recibidos
Mensajes enviados


Información: tipo, texto, fecha, usuario
Diseño en tabla semántica (thead, tbody)

Página usuario registrado (usuarioRegistrado.html)
Menú de gestión de cuenta del usuario con todas las opciones disponibles.
Características:

Secciones organizadas:

Gestión de cuenta (cambiar datos personales)
Gestión de anuncios
Gestión de mensajes
Servicios adicionales (folletos)


Formularios inline para cambios rápidos

Página solicitar folleto (solicitarFolleto.html)
Página para solicitar un folleto publicitario impreso de un anuncio.
Características:

Tabla de precios según especificaciones
Formulario dividido en fieldsets:

Datos personales
Dirección de envío
Especificaciones del folleto (color, copias, resolución)


Cálculo de coste

Página respuesta mensaje (respuestaMensaje.html)
Muestra una confirmación de que se ha enviado (almacenado en la base de datos) un mensaje. Se muestran los datos introducidos en el formulario por el usuario para enviar el mensaje.
Características:

Confirmación visual
Resumen de datos enviados
Información del destinatario

Página respuesta folleto (respuestasolicitarFolleto.html)
Confirmación de solicitud de folleto con resumen completo del pedido.
Características:

Mensaje de éxito destacado
Resumen detallado en lista
Coste total del folleto

Página con error 404 (error404.html)
Página que muestra el error 404 para las páginas que faltan por crear.
Página con error de que el usuario no está registrado (errorRegistro.html)
Error para las páginas que solo pueden acceder los usuarios registrados como es el caso de mensaje.html o anuncio.html.

🎨 Mejoras Implementadas
Eliminación de "Divitis"
El proyecto ha sido refactorizado para eliminar el uso excesivo de divs innecesarios, implementando HTML5 semántico:
Elementos semánticos utilizados:

<fieldset> y <legend>: Para agrupar campos de formularios
<dl>, <dt>, <dd>: Para listas de definiciones (información de pisos)
<figure> y <figcaption>: Para imágenes con descripción
<article> y <section>: Para contenido independiente y secciones
<menu>: Para listas de acciones
Labels envolventes: Input dentro de label para mejor accesibilidad

Estructura del Header (mantenida con divs por compatibilidad CSS):
html<header class="main-header">
    <div class="header-container">
        <div class="logo-area">
            <!-- Logo -->
        </div>
        <nav class="main-nav">
            <!-- Navegación -->
        </nav>
        <form class="login-form">
            <!-- Login -->
        </form>
    </div>
</header>
Beneficios obtenidos:

✅ Mejor SEO: Los motores de búsqueda entienden mejor la estructura
✅ Mayor accesibilidad: Lectores de pantalla navegan más fácilmente
✅ Menos código: Reducción del 40% en líneas HTML
✅ CSS más limpio: Uso directo de Grid y Flexbox en elementos semánticos
✅ Mejor mantenibilidad: Código más claro y comprensible


🎯 Características Técnicas
CSS Moderno

Variables CSS: Sistema de diseño consistente con variables reutilizables
Grid Layout: Diseño responsive de cards y formularios
Flexbox: Alineación y distribución de elementos
Transiciones: Efectos suaves en hover y focus
Media Queries: Diseño responsive para móviles y tablets

Accesibilidad

Formularios accesibles: Labels correctamente asociados
ARIA labels: Donde es necesario
Navegación por teclado: Focus states claros
Contraste: Cumple con estándares WCAG

Estados de Sesión
css.logged-in .login-form { display: none; }
.logged-in .main-nav li.user-menu { display: inline-flex; }

📁 Estructura de Archivos
proyecto/
│
├── index.html
├── css/
│   ├── styles.css (estilos globales y header)
│   ├── index.css
│   ├── busqueda.css
│   ├── anuncio.css
│   ├── registro.css
│   ├── resultado.css
│   ├── mensaje.css
│   ├── misMensajes.css
│   ├── usuarioRegistrado.css
│   ├── solicitarFolleto.css
│   ├── respuestaMensaje.css
│   └── respuestaSolicitarFolleto.css
│
├── html/
│   ├── busqueda.html
│   ├── anuncio.html
│   ├── registro.html
│   ├── resultado.html
│   ├── mensaje.html
│   ├── misMensajes.html
│   ├── usuarioRegistrado.html
│   ├── indexVerificado.html
│   ├── solicitarFolleto.html
│   ├── respuestaMensaje.html
│   ├── respuestasolicitarFolleto.html
│   ├── Error404.html
│   └── ErrorRegistro.html
│
└── icons/
    ├── logo.png
    └── cactus.jpeg

🚀 Servidor
Para este proyecto hemos elegido utilizar el servidor de InfinityFree ya que tiene un espacio de almacenamiento de 5GB de forma gratuita, además tiene un ancho de banda ilimitado, y sobre todo porque ofrece subdominios gratuitos sin anuncios forzados. Por lo que creemos que es la mejor opción de forma gratuita que hemos visto.
URL del proyecto: proyectodawjuanysanti.free.nf

👥 Autores

Juan
Santi


📝 Notas de Desarrollo
Versión Actual: 2.0

Refactorización completa eliminando divitis
Implementación de HTML5 semántico
Mejora en accesibilidad y SEO
CSS moderno con Grid y Flexbox
Sistema de variables CSS consistente

Próximas Mejoras

 Integración con base de datos
 Sistema de autenticación funcional
 Validación JavaScript de formularios
 Paginación de resultados
 Filtros dinámicos
 Subida real de imágenes