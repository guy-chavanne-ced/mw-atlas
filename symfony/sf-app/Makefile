.PHONY: test-coverage
test-coverage:
	php -d xdebug.mode=coverage bin/phpunit --coverage-html ./var/test_coverage/

.PHONY: test
test:
	php -d SYMFONY_DEPRECATIONS_HELPER=disabled bin/phpunit --testdox
