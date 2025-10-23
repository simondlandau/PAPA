#!/bin/bash
telegram-cli -W server.pub -e "send_text Simon_Landau /var/www/html/telegram/d.msg" > /dev/null
exit 0;
