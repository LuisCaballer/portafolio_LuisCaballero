<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bing 📱</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <nav>
            <div class="Logo">Bing Web 📱</div>
            <ul class="menu">
                <li><a href="#">Inicio</a></li>
                <li><a href="#productos">Productos</a></li>
                <li><a href="#moviles">Móviles</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <section id="hero">
            <h1>Lo ultimo en tecnologia móvil</h1>
            <p>Los mejores telefono en alta calidad y a buen precio</p>
            <button class="boton">Ver Telefonos</button>
        </section>

        <section id="productos">
            <h2>Telefonos</h2>
            <div class="productos1">
                <div class="productos2">
                    <img src="IMG/movil 1.jpg" alt="iOS 15 Homescreen v2">
                    <h3>iOS 15 Homescreen v2</h3>
                    <p class="precio">700$</p>
                    <button>Ver detalles</button>
                </div>
                <div class="productos2">
                    <img src="IMG/movil 2.jpg" alt="iOS 15 Homescreen v2">
                    <h3>Infinix Note 50 Pro</h3>
                    <p class="precio">700$</p>
                    <button>Ver detalles</button>
                </div>
                <div class="productos2">
                    <img src="IMG/Movil 3.jpg" alt="iOS 15 Homescreen v2">
                    <h3>Galaxy A26 5G</h3>
                    <p class="precio">700$</p>
                    <button>Ver detalles</button>
                </div>
            </div>
        </section>

        <section id="contactos">
            <h2>Usuarios</h2>
            <?php

              include "comentario.php";
            
            ?>
            <form>
                <input type="text" placeholder="ID" required>
                <input type="text" placeholder="nombreyapellido" required>
                <input type="text" placeholder="Usuario" required>
                <input type="email" placeholder="Email" required>
                <input type="text" placeholder="nota" required>
                <input type="text" placeholder="fechanota" required>
                <input type="text" placeholder="created_at" required>
                <button type="submit">Enviar</button>

                <?php

                $query = $comentario->query("select * from comentarios");
                
                ?>

                <div class="col-lg-8 table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Usuario</th>
                            <th>Email</th>
                            <th>nota</th>
                            <th>fechanota</th>
                            <th>created_at</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php

                          while($datos = $query->fetch_object()){ ?>
                        <tr>
                            <th><?= $datos->id ?></th>
                            <th><?= $datos->nombreyapellido ?></th>
                            <th><?= $datos->usuario ?></th>
                            <th><?= $datos->email ?></th>
                            <th><?= $datos->nota ?></th>
                            <th><?= $datos->fechanota ?></th>
                            <th><?= $datos->created_at ?></th>
                        </tr>
                        <?php
                          }
                        
                        ?>
                        
                        
                    </tbody>

                </table>

            </div>
            </form>
            
        </section>
    </main>

    
    
</body>
</html>