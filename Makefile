##
## ====================================
## === MAKE DU PROJET MIDDLEWARE-HP ===
## ====================================
##
##
## === 🆘HELP =========================================================================
help: ## Show this help.
#	@echo "Symfony-And-Docker-Makefile"
#	@echo "---------------------------"
#	@echo "Usage: make [target]"
#	@echo ""
#	@echo "Targets:"
	@grep -E '(^[a-zA-Z0-9_-]+:.*?##.*$$)|(^##)' $(MAKEFILE_LIST) | awk 'BEGIN {FS = ":.*?## "}{printf "\033[32m%-30s\033[0m %s\n", $$1, $$2}' | sed -e 's/\[32m##/[33m/'
#------VARIABLES------#
#---symfony---#
RUN = docker exec -w '/app/symfony/sf-app' -it middleware-hp-php-1 
CONSOLE = $(RUN) bin/console
PHP = $(RUN) php
COMPOSER = $(RUN) composer
CMD_IMPORT = $(CONSOLE) app:IgorToMw
#---DOCKER---#
DOCKER = docker
DOCKER_COMPOSE = docker compose
#------TARGETS------#
## === 🆘DOCKER =======================================================================
docker-compose-up: ## Start docker containers.
	$(DOCKER_COMPOSE) up -d
	$(DOCKER_COMPOSE) ps
docker-compose-down: ## Stop docker containers.
	$(DOCKER_COMPOSE) down
docker-compose-ps:
	$(DOCKER_COMPOSE) ps
## === 🆘SYMFONY ======================================================================
console:
	$(CONSOLE)
cache-clear: ## Clear symfony cache.
	$(CONSOLE) cache:clear
change-mod: ## applic 777 everywhere, applic +x on console.
	chmod +x ./symfony/sf-app/bin/console
	sudo chmod -R 777 .
## - make
make-entity: ## Create new symfony entity.
	$(CONSOLE) ma:en
make-command: ## Create new symfony command.
	$(CONSOLE) ma:comm
## - doctrine
doctrine-renew: ## <-Drop, Create and update bdd
	$(CONSOLE) do:da:dr --force
	$(CONSOLE) do:da:cr
	$(CONSOLE) do:sc:up --force --complete
doctrine-force: ## Force bdd update, whithout using migrations.
	$(CONSOLE) do:sc:up --force --complete
doctrine-create: ## Create bdd.
	$(CONSOLE) do:da:cr
doctrine-drop: ## Drop bdd.
# //todo: ajouter une verification avant de supprimer
#	$(eval CONFIRM := $(shell read -p "Are you sure you want to reset the database? [y/N] " CONFIRM && echo $${CONFIRM:-N}))
#	@if [ "$(CONFIRM)" = "y" ]; 
#	then \
#		$(CONSOLE) do:da:dr
#	fi
	$(CONSOLE) do:da:dr --force
doctrine-update: ## Update bdd until the last migrations.
	$(CONSOLE) do:mi:mi
doctrine-diff: ## Generate migration by comparing database to mapping
	$(CONSOLE) do:mi:diff 
## - composer
composer-reinstall: ## Reinstall vendors.
	$(COMPOSER) clearcache
	sudo rm -rf symfony/sf-app/vendor/*
#	$(RUN) rm -rf /app/symfony/sf-app/vendor/*
	$(COMPOSER) install
## === 🆘APP CMDS =====================================================================
## - from Igor to Mw
import-list:
	$(CMD_IMPORT)
import-all: ## <-Start all Imports from Igor.
	$(CMD_IMPORT):all
import-brand: ## Import brands from Igor.
	$(CMD_IMPORT):brand
import-ap: ## Import aps from Igor.
	$(CMD_IMPORT):ap
import-building: ## Import buidings from Igor.
	$(CMD_IMPORT):building
import-campus: ## Import campuses from Igor.
	$(CMD_IMPORT):campus
import-classGroup: ## Import class groups from Igor.
	$(CMD_IMPORT):classGroup
import-classroom: ## Import classrooms from Igor.
	$(CMD_IMPORT):classroom
import-classroomCategory: ## Import classroom categories from Igor.
	$(CMD_IMPORT):classroomCategory
import-contract: ## Import contracts from Igor.
	$(CMD_IMPORT):contract
import-courseModule: ## Import course modules from Igor.
	$(CMD_IMPORT):courseModule
import-courseTopic: ## Import course topics from Igor.
	$(CMD_IMPORT):courseTopic
import-inscription: ## Import inscriptions from Igor.
	$(CMD_IMPORT):inscription
import-student: ## Import students from Igor.
	$(CMD_IMPORT):student
import-teacher: ## Import teachers from Igor.
	$(CMD_IMPORT):teacher
import-teacherContract: ## Import teacher contracts from Igor.
	$(CMD_IMPORT):contract
import-contractLine: ## Import contract lines from Igor.
	$(CMD_IMPORT):contractLine
## === 🆘TEST =========================================================================
test-run: ## Execute tests.
	$(PHP) bin/phpunit --testdox
test-debug: ## Execute tests, stop on first error.
	$(PHP) bin/phpunit --testdox --stop-on-error
test-coverage: ## Check test coverage, cf: ./var/test_coverage/index.html.
	$(PHP) -d xdebug.mode=coverage bin/phpunit --coverage-html ./var/test_coverage/
## 

