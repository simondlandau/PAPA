#!/bin/bash
/opt/jasperstarter/bin/jasperstarter pr /samba/DOOR/Reports/Evacuation_Staff.jrxml --jdbc-dir /home/simon/openxava-6.0/mysql-connector-java-5.1.38 -t mysql -u itmedia -f pdf -H 127.0.0.1 --db-port 3306 -n DOOR_Suite -o /samba/DOOR/Reports/Evacstaff -p send@O8streperous -r
