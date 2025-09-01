import pygame
import sys
import random

# Inicializamos Pygame
pygame.init()

# --- Configuración de la Pantalla y el Reloj ---
ANCHO, ALTO = 800, 600
pantalla = pygame.display.set_mode((ANCHO, ALTO))
pygame.display.set_caption("👽 ¡Aprende Python con Space Invaders!")
reloj = pygame.time.Clock()

# --- Colores ---
BLANCO = (255, 255, 255)
NEGRO = (0, 0, 0)
ROJO = (255, 0, 0)
AZUL = (0, 0, 255)

# --- Fuentes para el texto (Accesibilidad: texto de buen tamaño) ---
fuente_puntaje = pygame.font.Font(None, 40)
fuente_mensaje = pygame.font.Font(None, 75)

# --- Funciones de Utilidad ---
def mostrar_mensaje(msg, color, y_offset=0):
    mensaje = fuente_mensaje.render(msg, True, color)
    rect_mensaje = mensaje.get_rect(center=(ANCHO / 2, ALTO / 2 + y_offset))
    pantalla.blit(mensaje, rect_mensaje)

# --- Clases de Sprites ---
class Nave(pygame.sprite.Sprite):
    def __init__(self):
        super().__init__()
        self.image = pygame.Surface([50, 40])
        self.image.fill(BLANCO)
        self.rect = self.image.get_rect()
        self.rect.centerx = ANCHO / 2
        self.rect.bottom = ALTO - 20
        self.velocidad = 7
    
    def update(self):
        teclas = pygame.key.get_pressed()
        if (teclas[pygame.K_LEFT] or teclas[pygame.K_a]) and self.rect.left > 0:
            self.rect.x -= self.velocidad
        if (teclas[pygame.K_RIGHT] or teclas[pygame.K_d]) and self.rect.right < ANCHO:
            self.rect.x += self.velocidad

class Proyectil(pygame.sprite.Sprite):
    def __init__(self, x, y):
        super().__init__()
        self.image = pygame.Surface([5, 10])
        self.image.fill(ROJO)
        self.rect = self.image.get_rect()
        self.rect.center = (x, y)
        self.velocidad = -10
    
    def update(self):
        self.rect.y += self.velocidad

class Alien(pygame.sprite.Sprite):
    def __init__(self, x, y):
        super().__init__()
        self.image = pygame.Surface([30, 20])
        self.image.fill(AZUL)
        self.rect = self.image.get_rect()
        self.rect.x = x
        self.rect.y = y
        self.velocidad = 2

# --- Grupos de Sprites ---
grupo_sprites = pygame.sprite.Group()
grupo_proyectiles = pygame.sprite.Group()
grupo_aliens = pygame.sprite.Group()

# --- Variables del Juego ---
juego_activo = True
puntaje = 0

# Creamos la nave del jugador
nave_jugador = Nave()
grupo_sprites.add(nave_jugador)

# Creamos los aliens en una cuadrícula
for fila in range(4):
    for columna in range(10):
        alien = Alien(80 + columna * 60, 50 + fila * 40)
        grupo_aliens.add(alien)
        grupo_sprites.add(alien)

# Bucle principal del juego
while juego_activo:
    for evento in pygame.event.get():
        if evento.type == pygame.QUIT:
            juego_activo = False
        if evento.type == pygame.KEYDOWN:
            if evento.key == pygame.K_SPACE:
                proyectil = Proyectil(nave_jugador.rect.centerx, nave_jugador.rect.top)
                grupo_proyectiles.add(proyectil)
                grupo_sprites.add(proyectil)

    # --- Lógica del Juego ---
    
    # 1. Movimiento de la nave y los proyectiles
    grupo_sprites.update()
    
    # 2. Movimiento y rebote de los aliens
    alien_rebote = False
    for alien in grupo_aliens:
        if alien.rect.right >= ANCHO or alien.rect.left <= 0:
            alien_rebote = True
            break
    
    if alien_rebote:
        for alien in grupo_aliens:
            alien.velocidad *= -1 # Invertimos la dirección
            alien.rect.y += 20 # Los hacemos bajar un poco
    
    # 3. Detección de colisiones
    # Pygame se encarga de eliminar los sprites de los grupos
    colisiones = pygame.sprite.groupcollide(grupo_aliens, grupo_proyectiles, True, True)
    for alien_impactado in colisiones:
        puntaje += 10 # Sumamos puntos por cada alien derribado
        
    # 4. Condición de "Fin de Partida"
    # Si algún alien llega al final de la pantalla
    for alien in grupo_aliens:
        if alien.rect.bottom >= ALTO:
            juego_activo = False
            mostrar_mensaje("¡Los aliens invadieron!", ROJO)
    
    # Si todos los aliens son eliminados, ¡ganas!
    if not grupo_aliens:
        juego_activo = False
        mostrar_mensaje("¡Ganaste!", BLANCO)
        mostrar_mensaje(f"Puntaje Final: {puntaje}", BLANCO, y_offset=60)
    
    # --- Dibujamos en pantalla ---
    pantalla.fill(NEGRO)
    
    # Dibujamos todos los sprites en el grupo principal
    grupo_sprites.draw(pantalla)
    
    # Mostramos el puntaje
    texto_puntaje = fuente_puntaje.render(f"Puntaje: {puntaje}", True, BLANCO)
    pantalla.blit(texto_puntaje, [10, 10])

    pygame.display.flip()
    reloj.tick(60)

# Al final del juego, mostramos el mensaje de fin y esperamos a que el usuario cierre
if not grupo_aliens:
    mostrar_mensaje("¡Ganaste!", BLANCO)
    mostrar_mensaje(f"Puntaje Final: {puntaje}", BLANCO, y_offset=60)
else:
    mostrar_mensaje("¡Los aliens invadieron!", ROJO)
    mostrar_mensaje(f"Puntaje Final: {puntaje}", BLANCO, y_offset=60)

pygame.display.flip()
pygame.time.wait(3000) # Esperamos 3 segundos antes de cerrar
pygame.quit()
sys.exit()