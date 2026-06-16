<?php require_once "../app/Vistas/plantillas/header.php"; ?>

<section class="publicacion-hero">
    <div>
        <span class="etiqueta">Crear publicación</span>
        <h1>Publicá tu servicio en TRUEKAPP</h1>
        <p>
            Compartí lo que ofrecés o lo que estás buscando. Podés elegir si querés intercambiar
            por trueque, dinero o ambas modalidades.
        </p>
    </div>

    <div class="publicacion-ayuda">
        <h3>Consejos para publicar</h3>
        <ul>
            <li>Usá un título claro y directo.</li>
            <li>Explicá bien el servicio.</li>
            <li>Agregá una imagen si tenés.</li>
            <li>Indicá qué esperás recibir a cambio.</li>
        </ul>
    </div>
</section>

<section class="publicacion-layout">
    <div class="card formulario-publicacion">
        <h2>Datos de la publicación</h2>
        <p class="texto-ayuda">
            Completá los campos para que otros usuarios puedan encontrar y entender mejor tu publicación.
        </p>

        <form method="POST" action="<?= URL_BASE ?>publicacion/guardar" enctype="multipart/form-data">
            <label>Título del servicio</label>
            <input type="text" name="titulo" placeholder="Ej: Diseño de logos, clases de inglés, reparación de PC" required>

            <label>Descripción</label>
            <textarea name="descripcion" placeholder="Describí qué ofrecés o qué estás buscando" required></textarea>

            <label>Imagen o flyer</label>
            <input type="file" name="imagen" accept="image/*">

            <div class="campo-doble">
                <div>
                    <label>Categoría</label>
                    <select name="categoria_id" required>
                        <option value="">Seleccionar categoría</option>
                        <?php foreach ($categorias as $categoria): ?>
                            <option value="<?= $categoria["id"] ?>">
                                <?= htmlspecialchars($categoria["nombre"]) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div>
                    <label>Tipo de publicación</label>
                    <select name="tipo" required>
                        <option value="ofrezco">Ofrezco un servicio</option>
                        <option value="busco">Busco un servicio</option>
                    </select>
                </div>
            </div>

            <div class="campo-doble">
                <div>
                    <label>Modalidad</label>
                    <select name="modalidad" required>
                        <option value="trueque">Trueque</option>
                        <option value="dinero">Dinero</option>
                        <option value="ambos">Trueque o dinero</option>
                    </select>
                </div>

                <div>
                    <label>Precio, si aplica</label>
                    <input type="number" name="precio" placeholder="Ej: 50000">
                </div>
            </div>

            <label>¿Qué esperás recibir a cambio?</label>
            <textarea name="intercambio_esperado" placeholder="Ej: otro servicio, pago en efectivo, asesoría, reparación, etc."></textarea>

            <div class="acciones-formulario">
                <a href="<?= URL_BASE ?>" class="boton-secundario">Cancelar</a>
                <button type="submit">Publicar servicio</button>
            </div>
        </form>
    </div>

    <aside class="card vista-previa-publicacion">
        <h3>Así se verá tu publicación</h3>

        <div class="preview-card">
            <span class="badge">Ofrezco / Busco</span>
            <h4>Nombre del servicio</h4>
            <p>
                Una buena descripción ayuda a que más usuarios entiendan tu propuesta y se animen a contactarte.
            </p>
            <p><strong>Modalidad:</strong> Trueque, dinero o ambos</p>
            <p><strong>Categoría:</strong> Según selección</p>
        </div>

        <p class="texto-ayuda">
            Mientras más clara sea tu publicación, más posibilidades tendrás de generar un intercambio exitoso.
        </p>
    </aside>
</section>

<?php require_once "../app/Vistas/plantillas/footer.php"; ?>