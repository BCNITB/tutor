import pygame
import sys
import random

# Inicializamos Pygame
pygame.init()

# --- Configuración de la Pantalla y el Reloj ---
ANCHO, ALTO = 800, 600
pantalla = pygame.display.set_mode((ANCHO, ALTO))
pygame.display.set_caption("🏓 ¡Aprende Python con el Pong!")
reloj = pygame.time.Clock()

# --- Colores ---
BLANCO = (255, 255, 255)
NEGRO = (0, 0, 0)

# --- Fuentes para el texto (Accesibilidad: texto de buen tamaño) ---
fuente_puntaje = pygame.font.Font(None, 80)

# --- Elementos del Juego ---
# Pelota
radio_pelota = 10
pelota = pygame.Rect(ANCHO / 2 - radio_pelota, ALTO / 2 - radio_pelota, radio_pelota * 2, radio_pelota * 2)
velocidad_pelota_x = 7 * random.choice((1, -1)) # Velocidad y dirección aleatoria al inicio
velocidad_pelota_y = 7 * random.choice((1, -1))

# Paletas (jugador 1 y 2)
ancho_paleta = 15
alto_paleta = 100
jugador1 = pygame.Rect(10, ALTO / 2 - alto_paleta / 2, ancho_paleta, alto_paleta)
jugador2 = pygame.Rect(ANCHO - 25, ALTO / 2 - alto_paleta / 2, ancho_paleta, alto_paleta)

# Puntuación
puntaje_jugador1 = 0
puntaje_jugador2 = 0

# Función para reiniciar la pelota en el centro
def reiniciar_pelota():
    global velocidad_pelota_x, velocidad_pelota_y
    pelota.center = (ANCHO / 2, ALTO / 2)
    velocidad_pelota_x = 7 * random.choice((1, -1))
    velocidad_pelota_y = 7 * random.choice((1, -1))

# Función para mostrar los puntajes en pantalla
def mostrar_puntajes():
    # Renderizamos los textos de los puntajes
    texto_puntaje1 = fuente_puntaje.render(str(puntaje_jugador1), True, BLANCO)
    texto_puntaje2 = fuente_puntaje.render(str(puntaje_jugador2), True, BLANCO)
    
    # Dibujamos los puntajes en pantalla, cerca de la línea central
    pantalla.blit(texto_puntaje1, (ANCHO / 2 - 100, 20))
    pantalla.blit(texto_puntaje2, (ANCHO / 2 + 60, 20))

# --- Bucle Principal del Juego ---
while True:
    for evento in pygame.event.get():
        if evento.type == pygame.QUIT:
            pygame.quit()
            sys.exit()

    # --- Movimiento de los Jugadores (Accesibilidad: Teclas WASD y Flechas) ---
    teclas = pygame.key.get_pressed()
    if teclas[pygame.K_s]:
        jugador1.y += 7
    if teclas[pygame.K_w]:
        jugador1.y -= 7
    
    if teclas[pygame.K_DOWN]:
        jugador2.y += 7
    if teclas[pygame.K_UP]:
        jugador2.y -= 7
    
    # Aseguramos que las paletas no se salgan de la pantalla
    jugador1.y = max(jugador1.y, 0)
    jugador1.y = min(jugador1.y, ALTO - alto_paleta)
    jugador2.y = max(jugador2.y, 0)
    jugador2.y = min(jugador2.y, ALTO - alto_paleta)

    # --- Movimiento y Lógica de la Pelota ---
    pelota.x += velocidad_pelota_x
    pelota.y += velocidad_pelota_y

    # Rebote en los bordes superiores e inferiores
    if pelota.top <= 0 or pelota.bottom >= ALTO:
        velocidad_pelota_y *= -1
    
    # Rebote en las paletas
    if pelota.colliderect(jugador1) or pelota.colliderect(jugador2):
        velocidad_pelota_x *= -1
    
    # Lógica de puntuación: si la pelota sale, se reinicia y se suma un punto
    if pelota.left <= 0:
        puntaje_jugador2 += 1
        reiniciar_pelota()
    if pelota.right >= ANCHO:
        puntaje_jugador1 += 1
        reiniciar_pelota()

    # --- Dibujamos los elementos en la pantalla ---
    pantalla.fill(NEGRO)
    pygame.draw.rect(pantalla, BLANCO, jugador1)
    pygame.draw.rect(pantalla, BLANCO, jugador2)
    pygame.draw.ellipse(pantalla, BLANCO, pelota)
    pygame.draw.aaline(pantalla, BLANCO, (ANCHO / 2, 0), (ANCHO / 2, ALTO))
    
    # Dibujamos los puntajes
    mostrar_puntajes()

    # Actualizamos la pantalla
    pygame.display.flip()
    reloj.tick(60)