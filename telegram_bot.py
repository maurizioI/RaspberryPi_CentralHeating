#!/usr/bin/env python3.5
# -*- coding: utf-8 -*-

import telepot
from telepot.namedtuple import ReplyKeyboardMarkup, KeyboardButton, ReplyKeyboardRemove, ForceReply
import time
import subprocess

import os.path
import urllib.request
import json

### LOG IMPORT START ###

import logging
import logging.handlers
import argparse
import sys

### LOG IMPORT STOP ###

#emoncms read api key
#read_apikey = "&apikey=6e1562cbdaa8314338e8c191ad59cc5e";
URL_GET_ALL = "http://192.168.5.20/password/get_all"

# thermostat API
IP = "http://192.168.5.11/heating/api.php?"
GET_STATUS = IP + "get_status"
SET_STATUS = IP + "set_status="
GET_BOOST = IP + "get_boost"
SET_BOOST = IP + "set_boost="

#API key for open wheater map
WeatherAPIKey = "9752b0621f60200b862579593a99424f";

# The City id of Celenza Valfortore

WeatherCityID = "3179212"

# The City id of San Giuliano Terme
#WeatherCityID = "3179212";


# ID Maurizio: 317825242
# ID Mamma: 301051622
# ID Laura:

authorized_user = []
authorized_user.append(317825242)
authorized_user.append(301051622)
commands = ["/start", "/spegni_termostato", "/accendi_termostato", "/stato", "/attiva_modalita_manuale", "/disattiva_modalita_manuale"]
descriptions = ["mostra questo messaggio", "spegni il termostato", "accendi il termostato", "mostra lo stato del sistema",
                "accendi i termosifoni in modalità manuale", "spegni la modalità manuale"]

markup = ReplyKeyboardMarkup(keyboard=[
    ['/start', '/spegni_termostato','/accendi_termostato'],
    ['/attiva_modalita_manuale','/disattiva_modalita_manuale','/stato']
    ])


####### LOG SECTION ##########

# Deafults
LOG_FILENAME = "/tmp/telegram_thermostat.log"
LOG_LEVEL = logging.INFO  # Could be e.g. "DEBUG" or "WARNING"

# Define and parse command line arguments
parser = argparse.ArgumentParser(description="Telegram bot for Smart Thermostat Python service")
parser.add_argument("-l", "--log", help="file to write log to (default '" + LOG_FILENAME + "')")

# If the log file is specified on the command line then override the default
args = parser.parse_args()
if args.log:

        LOG_FILENAME = args.log

# Configure logging to log to a file, making a new file at midnight and keeping the last 7 day's data
# Give the logger a unique name (good practice)
logger = logging.getLogger(__name__)
# Set the log level to LOG_LEVEL
logger.setLevel(LOG_LEVEL)
# Make a handler that writes to a file, making a new file at midnight and keeping 3 backups
handler = logging.handlers.TimedRotatingFileHandler(LOG_FILENAME, when="midnight", backupCount=7)
# Format each log message like this
formatter = logging.Formatter('%(asctime)s %(levelname)-8s %(message)s')
# Attach the formatter to the handler
handler.setFormatter(formatter)
# Attach the handler to the logger
logger.addHandler(handler)

# Make a class we can use to capture stdout and sterr in the log
class MyLogger(object):
        def __init__(self, logger, level):
                """Needs a logger and a logger level."""
                self.logger = logger
                self.level = level

        def write(self, message):
                # Only log if there is a message (not just a new line)
                if message.rstrip() != "":
                        self.logger.log(self.level, message.rstrip())

# Replace stdout with logging to file at INFO level
sys.stdout = MyLogger(logger, logging.INFO)
# Replace stderr with logging to file at ERROR level
sys.stderr = MyLogger(logger, logging.ERROR)

######## TELEGRAM DEFINITION ##########

def print_start(chat_id):

    message = "Benvenuto in Smart Thermostat! Questi sono i comandi disponibili:\n"
    for item in range(len(commands)):
        message += commands[item] + ": " + descriptions[item] + "\n"

    #bot.sendMessage(chat_id,message, reply_markup=markup)
    bot.sendMessage(chat_id,message)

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
        # spegni termostato

        # use thermostat PHP API
        # returned value [succes,fail,already_set]

        try:
            response = urllib.request.urlopen(SET_STATUS + "off").read()
        except:
            bot.sendMessage(chat_id,"Impossibile connettersi al termostato")
            return
            
        content = response.decode("utf-8")
        print("result:", content)

        if content == "success":
            # termostat is active, so switch off using PHP functions
            bot.sendMessage(chat_id, "Termostato spento")
        elif content == "already_set":
            bot.sendMessage(chat_id, "Termostato già spento")
        else:
            bot.sendMessage(chat_id,"Impossibile connettersi al termostato")

    elif command == commands[2]:
        # accendi termostato

        # use thermostat PHP API
        # returned value [succes,fail,already_set]

        try:
            response = urllib.request.urlopen(SET_STATUS + "on").read()
        except:
            bot.sendMessage(chat_id,"Impossibile connettersi al termostato")
            return

        content = response.decode("utf-8")
        print("result:", content)

        if content == "success":
            # termostat is off, so switch on using PHP functions
            bot.sendMessage(chat_id, "Termostato acceso")
        elif content == "already_set":
            bot.sendMessage(chat_id, "Termostato già acceso")
        else:
            bot.sendMessage(chat_id,"Impossibile connettersi al termostato")

    elif command == commands[3]:
       # stato del sistema

        # use thermostat PHP API
        # returned value [on,off]

        try:
            response = urllib.request.urlopen(GET_STATUS).read()
        except:
            bot.sendMessage(chat_id,"Impossibile connettersi al termostato")
            return

        content = response.decode("utf-8")
        print("result:", content)

        if content == "on":
            termostato = "ON"
        elif content == "off":
            termostato = "OFF"
        else:
            bot.sendMessage(chat_id,"Impossibile connettersi al termostato")
            return

        data =  "Termostato: " + termostato

        try:
            response = urllib.request.urlopen(URL_GET_ALL).read()
            # data returned [temperature, boiler]
        except:
            bot.sendMessage(chat_id,"Impossibile connettersi al termostato")
            return

        #print("emoncms response:", response)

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

        external_url = "http://api.openweathermap.org/data/2.5/weather?id=" + WeatherCityID + "&appid=" + WeatherAPIKey + "&units=metric"

        try:
            with urllib.request.urlopen(external_url) as url:
                external_temp_json = json.loads(url.read().decode())
                external_temp = external_temp_json['main']['temp']
        except:
            external_temp = "Non disponibile"

        try:
            response = urllib.request.urlopen(GET_BOOST).read()
        except:
            bot.sendMessage(chat_id,"Impossibile connettersi al termostato")
            return

        content = response.decode("utf-8")
        print("result:", content)

        if content == "on":
            boost = "ON"
        elif content == "off":
            boost = "OFF"
        else:
            bot.sendMessage(chat_id,"Impossibile connettersi al termostato")
            return


        data += "\nModalità Manuale: " + boost
        data += "\nTemp. esterna: " + str(external_temp) + " °C"

        print("data:", data)

        try:
            bot.sendMessage(chat_id,data)
        except:
            print("error in sending message")
            return

    elif command == commands[4]:
        # attiva modalità manuale

        # use thermostat PHP API
        # returned value [succes,fail,already_set]

        try:
            response = urllib.request.urlopen(SET_BOOST + "on").read()
        except:
            bot.sendMessage(chat_id,"Impossibile connettersi al termostato")
            return

        content = response.decode("utf-8")
        print("result:", content)

        if content == "success":
            bot.sendMessage(chat_id, "Modalità manuale attivata")
        elif content == "already_set":
            bot.sendMessage(chat_id, "Modalità manuale già attiva")
        elif content == "fail":
            bot.sendMessage(chat_id, "Termostato OFF, impossibile attivare modalità manuale")
        else:
         bot.sendMessage(chat_id,"Impossibile connettersi al termostato")
         
    elif command == commands[5]:
        # disattiva modalità manuale

        # use thermostat PHP API
        # returned value [succes,fail,already_set]

        try:
            response = urllib.request.urlopen(SET_BOOST + "off").read()
        except:
            bot.sendMessage(chat_id,"Impossibile connettersi al termostato")
            return

        content = response.decode("utf-8")
        print("result:", content)

        if content == "success":
            bot.sendMessage(chat_id, "Modalità manuale disattivata")
        elif content == "already_set":
            bot.sendMessage(chat_id, "Modalità manuale non attiva")
        elif content == "fail":
            bot.sendMessage(chat_id, "Termostato OFF, impossibile disattivare modalità manuale")
        else:
            bot.sendMessage(chat_id,"Impossibile connettersi al termostato")

    else:
        bot.sendMessage(chat_id,"Comando non riconosciuto. Digita /start per la lista dei comandi")

bot = telepot.Bot('272161765:AAHJSK0-ZGypKY4wuYQd1Wl5hgovDJyg4Eg')     # BOT ID SmartThermostat
#bot = telepot.Bot('501884801:AAEdNZ4HAML2UFiFwzZGRJO9R4xV0opajr0')      # BOT ID SmartThermostatPisa
bot.message_loop(handle)
print('I am listening ...')

while 1:
    time.sleep(10)