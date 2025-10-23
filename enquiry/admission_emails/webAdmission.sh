#!/bin/bash
sendEmail -v -f "papasuite@gmail.com" -t "kavisham24@gmail.com" -cc "papasuite@gmail.com"\
 -u "Jahara Resident Application "\
 -o "message-content-type=html"\
 -o "message-file=/var/www/html/enquiry/admission_emails/webAdmission-1.html"  \
-s "smtp.gmail.com:587" -xu "papasuite@gmail.com" -o "tls=yes" -xp "send@Papamail";
