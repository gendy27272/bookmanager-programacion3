"""Pruebas del módulo de títulos: CP-07 a CP-11 (HU-05 a HU-08)."""
from tests.pages import TitulosPage, unico


def test_cp07_registrar_titulo_con_publicador(driver):
    """CP-07: un título con publicador se guarda y aparece en el listado."""
    titulos = TitulosPage(driver)
    nombre = unico("Libro QA")
    try:
        assert titulos.opciones_publicadores(), "La lista de publicadores no debe estar vacía"
        titulos.crear(nombre)
        assert "creó correctamente" in titulos.mensaje_exito()
        assert titulos.existe(nombre)
    finally:
        titulos.limpiar(nombre)


def test_cp08_registrar_titulo_sin_publicador(driver):
    """CP-08: sin publicador no se guarda y se muestra un error."""
    titulos = TitulosPage(driver)
    nombre = unico("Libro QA")
    titulos.crear(nombre, con_publicador=False)
    assert titulos.hay_errores()
    assert "crear.php" in driver.current_url
    titulos.listado()
    assert not titulos.existe(nombre)


def test_cp09_listar_titulos_con_publicador(driver):
    """CP-09: el listado muestra cada título junto con su editorial."""
    titulos = TitulosPage(driver)
    nombre = unico("Libro QA")
    try:
        publicador = titulos.crear(nombre)
        titulos.listado()
        assert titulos.titulo_pagina() == "Títulos"
        assert "Editorial" in titulos.encabezados()
        assert publicador in titulos.texto_fila(nombre)
    finally:
        titulos.limpiar(nombre)


def test_cp10_modificar_titulo(driver):
    """CP-10: al modificar un título el listado muestra el cambio."""
    titulos = TitulosPage(driver)
    nombre = unico("Libro QA")
    nuevo = unico("Libro QA Editado")
    try:
        titulos.crear(nombre)
        titulos.editar(nombre, nuevo)
        assert "actualizó correctamente" in titulos.mensaje_exito()
        assert titulos.existe(nuevo)
        assert not titulos.existe(nombre)
    finally:
        titulos.limpiar(nombre)
        titulos.limpiar(nuevo)


def test_cp11_eliminar_titulo_con_confirmacion(driver):
    """CP-11: al confirmar la eliminación el título desaparece del listado."""
    titulos = TitulosPage(driver)
    nombre = unico("Libro QA")
    titulos.crear(nombre)
    titulos.eliminar(nombre)
    assert "eliminó correctamente" in titulos.mensaje_exito()
    assert not titulos.existe(nombre)
