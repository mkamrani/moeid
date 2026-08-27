# Assessment 3
# One command:  make start

HOST ?= 127.0.0.1
PORT ?= 3000

.DEFAULT_GOAL := help

.PHONY: help doctor setup run start open

help:
	@echo "LightLab"
	@echo ""
	@echo "  make start    Install PHP/MySQL if needed, then run the site"
	@echo "  make setup    Install Homebrew PHP + MySQL and create the database"
	@echo "  make run      Start the PHP server at http://$(HOST):$(PORT)"
	@echo "  make open     Open the site in your browser"
	@echo "  make doctor   Show which PHP binary will be used"
	@echo ""
	@echo "First setup may ask for your Mac password (Homebrew)."

doctor:
	@if bin=$$(bash scripts/find-php.sh); then \
		echo "PHP: $$bin"; \
		$$bin -v | head -n 1; \
	else \
		echo "PHP not installed yet. Run: make setup"; \
		exit 1; \
	fi

setup:
	@bash scripts/bootstrap.sh

run:
	@bin=$$(bash scripts/find-php.sh) || { echo "PHP not found. Run: make setup"; exit 1; }; \
	echo ""; \
	echo "LightLab → http://$(HOST):$(PORT)"; \
	echo "Stop with Ctrl+C"; \
	echo ""; \
	$$bin -S $(HOST):$(PORT) -t . router.php

start: setup
	@$(MAKE) run

open:
	@open "http://$(HOST):$(PORT)" 2>/dev/null || xdg-open "http://$(HOST):$(PORT)" 2>/dev/null || true
