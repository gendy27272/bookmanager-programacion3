"""Configuración general de las pruebas automatizadas de BookManager."""
import os

# Dirección del sistema en el servidor local (Laragon)
BASE_URL = os.environ.get("BOOKMANAGER_URL", "http://localhost/bookmanager/")
if not BASE_URL.endswith("/"):
    BASE_URL += "/"

# Segundos máximos de espera explícita
TIMEOUT = 10

# Para ejecutar sin abrir ventana: set HEADLESS=1
HEADLESS = os.environ.get("HEADLESS", "0") == "1"
