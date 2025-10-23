#!/bin/bash
/opt/jasperstarter/bin/jasperstarter pr /samba/DOOR/Reports/Case_Labels.jrxml --jdbc-dir /usr/share/mysql-connector-java-5.0.8 -t mysql -u itmedia -f pdf -H 192.168.0.133 --db-port 3366 -n DOOR_Suite -o /samba/DOOR/Reports/Caselabels -p send@O8streperous -r
