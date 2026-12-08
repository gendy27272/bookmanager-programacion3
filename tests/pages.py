"""Page Objects: separan los localizadores de la lógica de cada prueba."""
from datetime import datetime

from selenium.common.exceptions import TimeoutException
from selenium.webdriver.common.by import By
from selenium.webdriver.support import expected_conditions as EC
from selenium.webdriver.support.ui import Select, WebDriverWait

from tests.config import BASE_URL, TIMEOUT


def unico(prefijo):
    """Genera un nombre único para que cada ejecución sea independiente."""
    return f"{prefijo} {datetime.now():%H%M%S%f}"[:50]


def lit(texto):
    """Convierte un texto en literal XPath seguro (maneja comillas)."""
    if "'" not in texto:
        return f"'{texto}'"
    if '"' not in texto:
        return f'"{texto}"'
    partes = texto.split("'")
    return "concat(" + ", \"'\", ".join(f"'{p}'" for p in partes) + ")"


class BasePage:
    def __init__(self, driver):
        self.driver = driver
        self.wait = WebDriverWait(driver, TIMEOUT)

    def abrir(self, ruta=""):
        self.driver.get(BASE_URL + ruta)

    def titulo_pagina(self):
        return self.wait.until(
            EC.visibility_of_element_located((By.CSS_SELECTOR, "header.topbar h1"))
        ).text.strip()

    def mensaje_exito(self):
        return self.wait.until(
            EC.visibility_of_element_located((By.CSS_SELECTOR, ".alert-success"))
        ).text

    def hay_errores(self):
        try:
            self.wait.until(EC.presence_of_element_located((By.CSS_SELECTOR, ".alert-danger")))
            return True
        except TimeoutException:
            return False

    def texto_errores(self):
        return " ".join(e.text for e in self.driver.find_elements(By.CSS_SELECTOR, ".alert-danger"))

    def menu(self, opcion):
        """Hace clic en una opción del menú lateral (Inicio, Tiendas, Títulos)."""
        enlace = self.wait.until(EC.element_to_be_clickable(
            (By.XPATH, f"//nav[@id='sidebar']//a[contains(normalize-space(.), '{opcion}')]")
        ))
        enlace.click()

    def opciones_menu(self):
        enlaces = self.driver.find_elements(By.CSS_SELECTOR, "#sidebar a.nav-link")
        return [e.text.strip() for e in enlaces]

    def fila(self, texto):
        return self.driver.find_elements(By.XPATH, f"//tbody/tr[td[normalize-space()={lit(texto)}]]")

    def existe(self, texto):
        return len(self.fila(texto)) > 0

    def _llenar(self, campo_id, valor):
        el = self.driver.find_element(By.ID, campo_id)
        el.clear()
        el.send_keys(valor)

    def _guardar(self):
        self.driver.find_element(By.CSS_SELECTOR, "form button[type='submit']").click()

    def _confirmar_eliminacion(self):
        self.wait.until(EC.element_to_be_clickable(
            (By.XPATH, "//form//button[contains(., 'eliminar')]"))).click()


class TiendasPage(BasePage):
    RUTA = "views/tiendas/"

    def listado(self):
        self.abrir(self.RUTA + "index.php")
        return self

    def nueva(self):
        self.abrir(self.RUTA + "crear.php")
        return self

    def crear(self, nombre, direccion="Calle Principal 1", ciudad="San Pedro", estado="SPM", zip_="21000"):
        self.nueva()
        self._llenar("nombre_tienda", nombre)
        self._llenar("dir_tienda", direccion)
        self._llenar("ciudad", ciudad)
        self._llenar("estado", estado)
        self._llenar("zip", zip_)
        self._guardar()

    def crear_vacia(self):
        self.nueva()
        self._guardar()

    def editar(self, nombre, nuevo_nombre):
        self.listado()
        self.fila(nombre)[0].find_element(By.XPATH, ".//a[contains(@href, 'editar.php')]").click()
        self._llenar("nombre_tienda", nuevo_nombre)
        self._guardar()

    def eliminar(self, nombre, confirmar=True):
        self.listado()
        self.fila(nombre)[0].find_element(By.XPATH, ".//a[contains(@href, 'eliminar.php')]").click()
        if confirmar:
            self._confirmar_eliminacion()
        else:
            self.wait.until(EC.element_to_be_clickable(
                (By.XPATH, "//form//a[contains(., 'Cancelar')]"))).click()

    def acciones_de(self, nombre):
        fila = self.fila(nombre)[0]
        return [a.text.strip() for a in fila.find_elements(By.CSS_SELECTOR, "td a")]

    def encabezados(self):
        return [th.text.strip() for th in self.driver.find_elements(By.CSS_SELECTOR, "thead th")]

    def limpiar(self, nombre):
        """Elimina la tienda de prueba si existe (limpieza al finalizar)."""
        self.listado()
        if self.existe(nombre):
            self.eliminar(nombre)


class TitulosPage(BasePage):
    RUTA = "views/titulos/"

    def listado(self):
        self.abrir(self.RUTA + "index.php")
        return self

    def nuevo(self):
        self.abrir(self.RUTA + "crear.php")
        return self

    def crear(self, titulo, tipo="novela", con_publicador=True):
        """Devuelve el nombre del publicador seleccionado (o None)."""
        self.nuevo()
        self._llenar("titulo", titulo)
        self._llenar("tipo", tipo)
        publicador = None
        if con_publicador:
            select = Select(self.driver.find_element(By.ID, "id_pub"))
            select.select_by_index(1)
            publicador = select.first_selected_option.text.strip()
        self._guardar()
        return publicador

    def opciones_publicadores(self):
        self.nuevo()
        select = Select(self.driver.find_element(By.ID, "id_pub"))
        return [o.text.strip() for o in select.options if o.get_attribute("value")]

    def editar(self, titulo, nuevo_titulo):
        self.listado()
        self.fila(titulo)[0].find_element(By.XPATH, ".//a[contains(@href, 'editar.php')]").click()
        self._llenar("titulo", nuevo_titulo)
        self._guardar()

    def eliminar(self, titulo):
        self.listado()
        self.fila(titulo)[0].find_element(By.XPATH, ".//a[contains(@href, 'eliminar.php')]").click()
        self._confirmar_eliminacion()

    def texto_fila(self, titulo):
        return self.fila(titulo)[0].text

    def encabezados(self):
        return [th.text.strip() for th in self.driver.find_elements(By.CSS_SELECTOR, "thead th")]

    def limpiar(self, titulo):
        self.listado()
        if self.existe(titulo):
            self.eliminar(titulo)