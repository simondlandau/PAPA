#!/bin/bash
sendEmail -v -f "papasuite@gmail.com" -t "simondlandau@gmail.com" -cc "simon@landau.ws"\
 -u "Jahara Resident Enquiry "\
 -a "/var/www/html/Jahara/Welcome.pdf"\
 -o "message-content-type=html"\
 -o "message-file=/var/www/html/enquiry/admission_emails/donors-1.html"  \
-s "smtp.gmail.com:587" -xu "papasuite@gmail.com" -o "tls=yes" -xp "jucw bbay mlrr cmpr";
