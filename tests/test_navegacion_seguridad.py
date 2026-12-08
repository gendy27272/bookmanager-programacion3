"""Pruebas de navegación y seguridad: CP-12 (HU-09) y CP-13 (HU-10)."""
from tests.config import BASE_URL
from tests.pages import BasePage, TiendasPage


def test_cp12_navegacion_menu_lateral(driver):
    """CP-12: las opciones Inicio, Tiendas y Títulos del menú abren su módulo."""
    pagina = BasePage(driver)
    pagina.abrir("index.php")
    opciones = " ".join(pagina.opciones_menu())
    for opcion in ("Inicio", "Tiendas", "Títulos"):
        assert opcion in opciones

    pagina.menu("Tiendas")
    assert "views/tiendas/index.php" in driver.current_url
    assert pagina.titulo_pagina() == "Tiendas"

    pagina.menu("Títulos")
    assert "views/titulos/index.php" in driver.current_url
    assert pagina.titulo_pagina() == "Títulos"

    pagina.menu("Inicio")
    assert driver.current_url.startswith(BASE_URL)
    assert "views/" not in driver.current_url


def test_cp13_entrada_con_inyeccion_sql(driver):
    """CP-13: una cadena de inyección SQL no altera la base ni rompe la aplicación."""
    tiendas = TiendasPage(driver)
    ataque = "Prueba'); DROP TABLE tiendas;-- QA"
    try:
        tiendas.crear(ataque)
        # La aplicación debe seguir respondiendo, sin errores de PHP ni de SQL
        tiendas.listado()
        fuente = driver.page_source
        assert "Fatal error" not in fuente
        assert "SQLSTATE" not in fuente
        assert tiendas.titulo_pagina() == "Tiendas"
        # La tabla sigue existiendo y el listado se muestra
        assert "Listado de tiendas" in fuente
        assert "Nombre" in tiendas.encabezados()
    finally:
        tiendas.limpiar(ataque)
