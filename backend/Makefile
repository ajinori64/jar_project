create:
	@make dummy-create
	@make dummy-copy
	@make permission-set
dummy-create:
	mkdir /dmy
	composer create-project --prefer-dist laravel/laravel /dmy
dummy-copy:
	cp -r /dmy/* /work/backend/
	cp /dmy/.env /work/backend/
permission-set:
	chown -R www-data:www-data /work/backend
	chmod -R 755 /work/backend/storage
	chmod -R 777 storage /work/backend/bootstrap/cache
	php artisan key:generate
	exit