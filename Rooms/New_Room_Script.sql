<!-- Apply New Chapel Room -->
UPDATE `DOOR_Suite`.`Rooms` SET `Zone` = '4', `Block` = 'Main House', `Room` = 'Chapel', `Bed` = '5', `Rooms_Key` = 'Z4MHChapel5', `Roomname` = 'Chapel B5' WHERE (`ID` = '8');
<!-- Replace Main House Index -->
Copy index_mainhouse.php /Rooms/
<!-- Add New Room Function -->
Copy update_8_status.php /Rooms/


<!-- Apply LT Room -->
UPDATE `DOOR_Suite`.`Rooms` SET `Zone` = '5', `Block` = 'Lower Terrace', `Room` = 'LTP', `Bed` = '21', `Rooms_Key` = 'Z5LTP3', `Roomname` = 'Room 4 Bed 3' WHERE (`ID` = '9');
<!-- Replace LT Index -->
Copy index_LT.php /Rooms/
<!-- Add New Room Function -->
Copy update_9_status.php /Rooms/

