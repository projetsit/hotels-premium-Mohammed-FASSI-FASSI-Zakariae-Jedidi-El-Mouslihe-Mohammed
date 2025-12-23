# Commandes pour lancer le projet

git clone 
cd hotels-premium

docker-compose up -d --build
docker exec -it hotels_php composer install
docker exec -it hotels_php php bin/console doctrine:schema:create
docker exec -it hotels_php php bin/console doctrine:fixtures:load --no-interaction

# Autres commandes
docker exec -it hotels_php composer install
docker exec -it hotels_php php bin/console doctrine:schema:create
docker exec -it hotels_php php bin/console doctrine:fixtures:load --no-interaction
