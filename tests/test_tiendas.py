"""Pruebas del módulo de tiendas: CP-01 a CP-05 (HU-01 a HU-04)."""
from tests.pages import TiendasPage, unico


def test_cp01_registrar_tienda_valida(driver):
    """CP-01: una tienda con datos válidos se guarda y aparece en el listado."""
    tiendas = TiendasPage(driver)
    nombre = unico("Tienda QA")
    try:
        tiendas.crear(nombre)
        assert "creó correctamente" in tiendas.mensaje_exito()
        assert tiendas.existe(nombre)
    finally:
        tiendas.limpiar(nombre)


def test_cp02_registrar_tienda_con_campos_vacios(driver):
    """CP-02: sin datos obligatorios no se guarda y se muestra un error."""
    tiendas = TiendasPage(driver)
    tiendas.crear_vacia()
    assert tiendas.hay_errores()
    assert "crear.php" in driver.current_url


def test_cp03_listar_tiendas(driver):
    """CP-03: el listado muestra las tiendas con las acciones editar y eliminar."""
    tiendas = TiendasPage(driver)
    nombre = unico("Tienda QA")
    try:
        tiendas.crear(nombre)
        tiendas.listado()
        assert tiendas.titulo_pagina() == "Tiendas"
        assert "Nombre" in tiendas.encabezados()
        assert tiendas.existe(nombre)
        acciones = " ".join(tiendas.acciones_de(nombre))
        assert "Editar" in acciones and "Eliminar" in acciones
    finally:
        tiendas.limpiar(nombre)


def test_cp04_modificar_tienda(driver):
    """CP-04: al modificar una tienda el listado refleja el cambio."""
    tiendas = TiendasPage(driver)
    nombre = unico("Tienda QA")
    nuevo = unico("Tienda QA Editada")
    try:
        tiendas.crear(nombre)
        tiendas.editar(nombre, nuevo)
        assert "actualizó correctamente" in tiendas.mensaje_exito()
        assert tiendas.existe(nuevo)
        assert not tiendas.existe(nombre)
    finally:
        tiendas.limpiar(nombre)
        tiendas.limpiar(nuevo)


def test_cp05_eliminar_tienda_con_confirmacion(driver):
    """CP-05: al confirmar la eliminación la tienda desaparece del listado."""
    tiendas = TiendasPage(driver)
    nombre = unico("Tienda QA")
    tiendas.crear(nombre)
    tiendas.eliminar(nombre, confirmar=True)
    assert "eliminó correctamente" in tiendas.mensaje_exito()
    assert not tiendas.existe(nombre)
