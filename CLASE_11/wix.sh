#!/bin/bash

# Verificar que se haya pasado al menos un parámetro (nombre del proyecto)
if [ -z "$1" ]; then
  echo "❌ Error: falta el nombre del proyecto."
  echo "Uso: ./wix.sh nombre_proyecto [contenido_index]"
  exit 1
fi

# Asignar variables
proyecto="$1"
contenido="${2:-<?php echo 'Sitio creado automáticamente'; ?>}"

mkdir -p "$proyecto/css/user"
mkdir -p "$proyecto/css/admin"
mkdir -p "$proyecto/img/avatars"
mkdir -p "$proyecto/img/buttons"
mkdir -p "$proyecto/img/products"
mkdir -p "$proyecto/img/pets"
mkdir -p "$proyecto/js/validations"
mkdir -p "$proyecto/js/effects"
mkdir -p "$proyecto/tpl"
mkdir -p "$proyecto/php"

echo "$contenido" > "$proyecto/index.php"

cat > "$proyecto/css/user/estilo.css" <<EOL
/* Archivo de estilo para usuario */
EOL

cat > "$proyecto/css/admin/estilo.css" <<EOL
/* Archivo de estilo para admin */
EOL

cat > "$proyecto/js/validations/login.js" <<EOL
// Script de validación de login
EOL

cat > "$proyecto/js/validations/register.js" <<EOL
// Script de validación de registro
EOL

cat > "$proyecto/js/effects/panels.js" <<EOL
// Efectos de paneles
EOL

cat > "$proyecto/tpl/main.tpl" <<EOL
<!-- Plantilla principal -->
EOL

cat > "$proyecto/tpl/login.tpl" <<EOL
<!-- Plantilla de login -->
EOL

cat > "$proyecto/tpl/register.tpl" <<EOL
<!-- Plantilla de registro -->
EOL

cat > "$proyecto/tpl/panel.tpl" <<EOL
<!-- Plantilla del panel -->
EOL

cat > "$proyecto/tpl/profile.tpl" <<EOL
<!-- Plantilla de perfil -->
EOL

cat > "$proyecto/tpl/crud.tpl" <<EOL
<!-- Plantilla CRUD -->
EOL

cat > "$proyecto/php/create.php" <<EOL
<?php
// Código para crear un registro
?>
EOL

cat > "$proyecto/php/read.php" <<EOL
<?php
// Código para leer un registro
?>
EOL

cat > "$proyecto/php/update.php" <<EOL
<?php
// Código para actualizar un registro
?>
EOL

cat > "$proyecto/php/delete.php" <<EOL
<?php
// Código para eliminar un registro
?>
EOL

cat > "$proyecto/php/dbconect.php" <<EOL
<?php
// Código para conectar a la base de datos
?>
EOL
