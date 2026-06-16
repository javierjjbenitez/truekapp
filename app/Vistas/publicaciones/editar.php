<?php require_once "../app/Vistas/plantillas/header.php"; ?>

<section class="publicacion-hero">
    <div>
        <span class="etiqueta">Editar publicación</span>
        <h1>Actualizar servicio</h1>
        <p>
            Modificá los datos de tu publicación para mantenerla clara, actualizada y atractiva
            para otros usuarios de TRUEKAPP.
        </p>
    </div>

    <div class="publicacion-ayuda">
        <h3>Recomendación</h3>
        <ul>
            <li>Actualizá el precio si cambió.</li>
            <li>Revisá que la descripción sea clara.</li>
            <li>Elegí la categoría correcta.</li>
            <li>Desactivá publicaciones que ya no estén disponibles.</li>
        </ul>
    </div>
</section>

<section class="publicacion-layout">
    <div class="card formulario-publicacion">
        <h2>Datos de la publicación</h2>

        <form method="POST" action="<?= URL_BASE ?>publicacion/actualizar/<?= $publicacion["id"] ?>">
            <label>Título del servicio</label>
            <input 
                type="text" 
                name="titulo" 
                value="<?= htmlspecialchars($publicacion["titulo"]) ?>" 
                required
            >

            <label>Descripción</label>
            <textarea name="descripcion" required><?= htmlspecialchars($publicacion["descripcion"]) ?></textarea>

            <div class="campo-doble">
                <div>
                    <label>Categoría</label>
                    <select name="categoria_id" required>
                        <?php foreach ($categorias as $categoria): ?>
                            <option 
                                value="<?= $categoria["id"] ?>"
                                <?= ($categoria["id"] == $publicacion["categoria_id"]) ? "selected" : "" ?>
                            >
                                <?= htmlspecialchars($categoria["nombre"]) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div>
                    <label>Tipo de publicación</label>
                    <select name="tipo" required>
                        <option value="ofrezco" <?= ($publicacion["tipo"] == "ofrezco") ? "selected" : "" ?>>
                            Ofrezco un servicio
                        </option>
                        <option value="busco" <?= ($publicacion["tipo"] == "busco") ? "selected" : "" ?>>
                            Busco un servicio
                        </option>
                    </select>
                </div>
            </div>

            <div class="campo-doble">
                <div>
                    <label>Modalidad</label>
                    <select name="modalidad" required>
                        <option value="trueque" <?= ($publicacion["modalidad"] == "trueque") ? "selected" : "" ?>>
                            Trueque
                        </option>
                        <option value="dinero" <?= ($publicacion["modalidad"] == "dinero") ? "selected" : "" ?>>
                            Dinero
                        </option>
                        <option value="ambos" <?= ($publicacion["modalidad"] == "ambos") ? "selected" : "" ?>>
                            Trueque o dinero
                        </option>
                    </select>
                </div>

                <div>
                    <label>Precio, si aplica</label>
                    <input 
                        type="number" 
                        name="precio" 
                        value="<?= htmlspecialchars($publicacion["precio"]) ?>"
                    >
                </div>
            </div>

            <label>¿Qué esperás recibir a cambio?</label>
            <textarea name="intercambio_esperado"><?= htmlspecialchars($publicacion["intercambio_esperado"]) ?></textarea>

            <div class="acciones-formulario">
                <a href="<?= URL_BASE ?>usuario/perfil" class="boton-secundario">Cancelar</a>
                <button type="submit">Guardar cambios</button>
            </div>
        </form>
    </div>

    <aside class="card vista-previa-publicacion">
        <h3>Estado actual</h3>

        <p>
            <strong>Estado:</strong>
            <?= htmlspecialchars($publicacion["estado"]) ?>
        </p>

        <?php if (!empty($publicacion["imagen"])): ?>
            <img 
                src="<?= URL_BASE ?>subidas/<?= htmlspecialchars($publicacion["imagen"]) ?>" 
                class="detalle-imagen"
                alt="Imagen actual"
            >
        <?php endif; ?>

        <p class="texto-ayuda">
            Desde tu perfil también podés activar o desactivar esta publicación.
        </p>
    </aside>
</section>

<?php require_once "../app/Vistas/plantillas/footer.php"; ?>