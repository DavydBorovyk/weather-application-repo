<?php

include_once "database.php";

include_once __DIR__  . "../repositories/adminUserRepository.php";
include_once __DIR__  ."../repositories/cityRepository.php";
include_once __DIR__  ."../repositories/visitRepository.php";
include_once __DIR__  ."../repositories/visitorStatisticsRepository.php";

$database = new Database();

$cityRepo = new CityRepository($database);
$cityRepo->initTable();
$cityRepo->seed();

$adminUserRepo = new AdminUserRepository($database);
$adminUserRepo->initTable();
$adminUserRepo->seed();

$visitRepository = new VisitRepository($database);
$visitRepository->initTable();

$visitorStatisticsRepository =
    new VisitorStatisticsRepository($database);

$visitorStatisticsRepository->initTable();

echo "Successfully initialized the database and seeded the tables.";