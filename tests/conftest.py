"""Fixtures de pytest: navegador y captura automática de pantalla ante fallos."""
import os
from datetime import datetime

import pytest
from selenium import webdriver

from tests.config import HEADLESS

CARPETA_CAPTURAS = os.path.join(os.path.dirname(__file__), "capturas")


@pytest.fixture
def driver():
    opciones = webdriver.ChromeOptions()
    opciones.add_argument("--window-size=1366,900")
    if HEADLESS:
        opciones.add_argument("--headless=new")
    navegador = webdriver.Chrome(options=opciones)
    navegador.implicitly_wait(0)
    yield navegador
    navegador.quit()


@pytest.hookimpl(hookwrapper=True)
def pytest_runtest_makereport(item, call):
    resultado = yield
    reporte = resultado.get_result()
    if reporte.when == "call" and reporte.failed:
        navegador = item.funcargs.get("driver")
        if navegador:
            os.makedirs(CARPETA_CAPTURAS, exist_ok=True)
            marca = datetime.now().strftime("%H%M%S")
            navegador.save_screenshot(os.path.join(CARPETA_CAPTURAS, f"{item.name}_{marca}.png"))
