<div class="contenedor reestablecer">
    <?php include_once __DIR__ . '/../templates/nombre-sitio.php'; ?>
    <div class="contenedor-sm">
        <p class="descripcion-pagina">Ingresa tu Nuevo Password</p>

        <?php
            include_once __DIR__ . '/../templates/alertas.php';
            if($mostrar):
        ?>

        <form class="formulario" method="POST">
            <div class="campo">
                <label for="password">Password</label>
                <input type="password" id="password" placeholder="Tu Password" name="password" />
            </div>

            <div class="campo">
                <label for="password2">Repetir Password</label>
                <input type="password" id="password2" placeholder="Repite tu Password" name="password2" />
            </div>

            <input type="submit" class="boton" value="Guardar" />
        </form>

        <?php endif; ?>

        <div class="acciones">
            <a href="/">¿Ya tienes una cuenta? Iniciar Sesión</a>
            <a href="/crear">¿Aún no tienes una cuenta? Obten una</a>
        </div>
    </div>
    <!--.contenedor-sm-->
</div>
