import pygame
import sys
import random

# Inicializamos Pygame
pygame.init()

# --- Configuración de la Pantalla ---
ANCHO, ALTO = 600, 400
pantalla = pygame.display.set_mode((ANCHO, ALTO))
pygame.display.set_caption("🐍 ¡Aprende Python con la Serpiente!")

# --- Colores ---
BLANCO = (255, 255, 255)
NEGRO = (0, 0, 0)
VERDE = (0, 255, 0)
ROJO = (255, 0, 0)

# --- Variables del Juego ---
tamano_bloque = 10
reloj = pygame.time.Clock()
velocidad = 15  # Velocidad de la serpiente (cuantos frames por segundo se actualiza)

# --- Fuentes para el texto (Accesibilidad: ¡El puntaje es visible!) ---
fuente_puntaje = pygame.font.Font(None, 35)
fuente_mensaje = pygame.font.Font(None, 75)

# Función para mostrar mensajes en pantalla
def mostrar_mensaje(msg, color):
    # Renderizamos el texto para poder mostrarlo
    mensaje = fuente_mensaje.render(msg, True, color)
    # Centramos el mensaje en la pantalla
    rect_mensaje = mensaje.get_rect(center=(ANCHO / 2, ALTO / 2))
    pantalla.blit(mensaje, rect_mensaje)

# Función principal del juego
def juego():
    # Posición inicial y cuerpo de la serpiente
    posicion_x = ANCHO / 2
    posicion_y = ALTO / 2
    velocidad_x = 0
    velocidad_y = 0
    cuerpo_serpiente = []
    longitud_serpiente = 1

    # Posición inicial de la comida (generada aleatoriamente)
    posicion_comida_x = round(random.randrange(0, ANCHO - tamano_bloque) / 10.0) * 10.0
    posicion_comida_y = round(random.randrange(0, ALTO - tamano_bloque) / 10.0) * 10.0

    juego_activo = True
    juego_terminado = False

    while juego_activo:
        while juego_terminado:
            pantalla.fill(NEGRO)
            # Mensaje de fin de partida (Accesibilidad: texto claro y de buen tamaño)
            mostrar_mensaje("¡Fin del Juego!", ROJO)
            mostrar_mensaje(f"Puntaje: {longitud_serpiente - 1}", BLANCO) # Mostramos el puntaje
            pygame.display.update()

            for evento in pygame.event.get():
                if evento.type == pygame.QUIT:
                    juego_activo = False
                    juego_terminado = False
                if evento.type == pygame.KEYDOWN:
                    if evento.key == pygame.K_q:  # Presionar Q para salir
                        juego_activo = False
                        juego_terminado = False
                    if evento.key == pygame.K_r:  # Presionar R para reiniciar
                        juego() # Llamamos a la función juego de nuevo para reiniciar
        
        for evento in pygame.event.get():
            if evento.type == pygame.QUIT:
                juego_activo = False
            # Manejo de teclas: flechas y WASD para mayor accesibilidad
            if evento.type == pygame.KEYDOWN:
                if (evento.key == pygame.K_LEFT or evento.key == pygame.K_a) and velocidad_x != tamano_bloque:
                    velocidad_x = -tamano_bloque
                    velocidad_y = 0
                elif (evento.key == pygame.K_RIGHT or evento.key == pygame.K_d) and velocidad_x != -tamano_bloque:
                    velocidad_x = tamano_bloque
                    velocidad_y = 0
                elif (evento.key == pygame.K_UP or evento.key == pygame.K_w) and velocidad_y != tamano_bloque:
                    velocidad_y = -tamano_bloque
                    velocidad_x = 0
                elif (evento.key == pygame.K_DOWN or evento.key == pygame.K_s) and velocidad_y != -tamano_bloque:
                    velocidad_y = tamano_bloque
                    velocidad_x = 0

        # --- Lógica del Juego ---
        # 1. Comprobamos si la serpiente choca con los bordes
        if posicion_x >= ANCHO or posicion_x < 0 or posicion_y >= ALTO or posicion_y < 0:
            juego_terminado = True

        # 2. Actualizamos la posición de la serpiente
        posicion_x += velocidad_x
        posicion_y += velocidad_y
        
        pantalla.fill(NEGRO)
        
        # 3. Dibujamos la comida
        pygame.draw.rect(pantalla, ROJO, [posicion_comida_x, posicion_comida_y, tamano_bloque, tamano_bloque])

        # 4. Agregamos la nueva cabeza de la serpiente
        cabeza_serpiente = []
        cabeza_serpiente.append(posicion_x)
        cabeza_serpiente.append(posicion_y)
        cuerpo_serpiente.insert(0, cabeza_serpiente)

        # 5. Si la serpiente no come, eliminamos la cola
        if len(cuerpo_serpiente) > longitud_serpiente:
            del cuerpo_serpiente[-1]

        # 6. Comprobamos si la serpiente choca consigo misma
        for bloque in cuerpo_serpiente[1:]:
            if bloque == cabeza_serpiente:
                juego_terminado = True

        # 7. Dibujamos la serpiente
        for bloque in cuerpo_serpiente:
            pygame.draw.rect(pantalla, VERDE, [bloque[0], bloque[1], tamano_bloque, tamano_bloque])
        
        # 8. Mostramos el puntaje en la esquina superior izquierda
        puntaje = fuente_puntaje.render("Puntaje: " + str(longitud_serpiente - 1), True, BLANCO)
        pantalla.blit(puntaje, [0, 0])

        # 9. Comprobamos si la serpiente come la comida
        if posicion_x == posicion_comida_x and posicion_y == posicion_comida_y:
            longitud_serpiente += 1
            # Reubicamos la comida en una nueva posición aleatoria
            posicion_comida_x = round(random.randrange(0, ANCHO - tamano_bloque) / 10.0) * 10.0
            posicion_comida_y = round(random.randrange(0, ALTO - tamano_bloque) / 10.0) * 10.0

        pygame.display.update()
        reloj.tick(velocidad) # Controlamos la velocidad del juego

    # Salimos del juego
    pygame.quit()
    sys.exit()

# ¡Ejecutamos el juego!
juego()