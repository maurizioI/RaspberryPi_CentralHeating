#!/usr/bin/env python
# -*- coding: utf-8 -*-

import telepot
from telepot.namedtuple import ReplyKeyboardMarkup, KeyboardButton, ReplyKeyboardRemove, ForceReply
import time
import subprocess

import os.path
import urllib.request

#URL_GET_ALL = '/password/get_all'
ARDUINO_URL = "http//192.168.5.20"
#ARDUINO_URL = "http://192.168.1.70"
URL_GET_ALL = "http://192.168.5.20/password/get_all";

# ID Maurizio: 317825242
# ID Mamma: 301051622

authorized_user = []
authorized_user.append(317825242)
authorized_user.append(301051622)
commands = ["/start", "/spegni_termostato", "/accendi_termostato", "/stato"]
descriptions = ["mostra questo messaggio", "spegni il termostato", "accendi il termostato", "mostra lo stato del sistema"]

markup = ReplyKeyboardMarkup(keyboard=[
    ['/start', '/spegni_termostato'],
    ['/accendi_termostato','/stato']
    ])


def print_start(chat_id):
    message = "Benvenuto in Smart Thermostat! Questi sono i comandi disponibili:\n"
    for item in range(len(commands)):
        message += commands[item] + ": " + descriptions[item] + "\n"
    
    bot.sendMessage(chat_id,message, reply_markup=markup)
	
def handle(msg):
    content_type, chat_type, chat_id = telepot.glance(msg)
    print('Chat:', content_type, chat_type, chat_id)
    
    if chat_id not in authorized_user:
        print("Not authorized ID:", chat_id)
        bot.sendMessage(chat_id, "Spiacente, non sei un utente autorizzato!")
        return
        
    if content_type != 'text':
        bot.sendMessage(chat_id,"Comando non riconosciuto. Digita /start per la lista dei comandi")
        return
	
    command = msg['text']
    print("Got command:", command)
	
    if command == commands[0]:
        print_start(chat_id)
    elif command == commands[1]:
        # check if status is ON --> if schedule/status exists
        #php_functions = PHP(functions_file_path)
        #result_raw = php_functions.get_raw('isThermostatActive',[]) # get a return value as a raw string
        #result_dict = php_functions.get_dict('isThermostatActive', []) # get return values as a python dictionary
        #print result_raw
        #print result_dict
        
        if os.path.exists("schedule/status"):
            # termostat is active, so switch off using PHP functions
            subprocess.call(["php", "/var/www/html/heating/status.php"])
        
        bot.sendMessage(chat_id, "Termostato spento")
    elif command == commands[2]:
        if not os.path.exists("schedule/status"):
            # termostat is off, so switch on using PHP functions
            subprocess.call(["php", "/var/www/html/heating/status.php"])
        
        bot.sendMessage(chat_id, "Termostato acceso")
    elif command == commands[3]:
        # stato del sistema
        if os.path.exists("schedule/status"):
            termostato = "ON"
        else:
            termostato = "OFF"
        data =  "Termostato: " + termostato

        try:
            response = urllib.request.urlopen(URL_GET_ALL).read()
        except:
            bot.sendMessage(chat_id,"Impossibile connettersi al termostato")
            return
        
        print(data)
        
        content = response.decode("utf-8")    
        tmp = content.split('close')
        tmp = tmp[1].strip()
        result = tmp.split(",")

        # temp = $data[0], humidity = $data[1], hindex = $data[2], status = $data[3], mode = $data[4]
        #print(result[3])
        if result[3] == "1":
            riscaldamento = "OFF"
        else:
            riscaldamento = "ON"
        data += "\nRiscaldamento: " + riscaldamento
        data += "\nTemperatura: " + result[0] + " °C" 
        data += "\nUmidita': " + result[1] + " %"
        data += "\nTemp. percepita: " + result[2] + " °C"
        
        bot.sendMessage(chat_id,data)
    else:
        bot.sendMessage(chat_id,"Comando non riconosciuto. Digita /start per la lista dei comandi")
	
bot = telepot.Bot('272161765:AAHJSK0-ZGypKY4wuYQd1Wl5hgovDJyg4Eg')
bot.message_loop(handle)
print('I am listening ...')

while 1:
    time.sleep(10)
