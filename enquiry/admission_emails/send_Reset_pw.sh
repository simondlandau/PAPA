#!/bin/bash
sendEmail -v -f "papasuite@gmail.com" -t "simon@landau.ws"\
 -u "Jahara Resident Admission "\
 -o "message-content-type=html"\
 -o "message-file=/var/www/html/enquiry/admission_emails/Reset_pw-1.html"  \
-s "smtp.gmail.com:587" -xu "papasuite@gmail.com" -o "tls=yes" -xp "send@Papamail";
