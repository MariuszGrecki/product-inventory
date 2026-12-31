docker compose up -d                              # start
docker compose down                               # stop
docker compose logs -f app                        # logi
docker compose exec app php artisan migrate       # artisan
docker compose exec app composer require ...      # composer
docker compose --profile tools run --rm node npm run build   # przebudowa assetów
docker compose exec app php artisan make:request StoreProductRequest
docker compose exec app php artisan make:controller Api/ProductController
docker compose exec app php artisan make:class Actions/CreateStockMovementAction
