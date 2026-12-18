#!/usr/bin/env python
# -*- coding: utf-8 -*-

import telepot
from telepot.aio.delegate import pave_event_space, per_chat_id, create_open
from telepot.namedtuple import ReplyKeyboardMarkup, KeyboardButton, ReplyKeyboardRemove, ForceReply
import asyncio
import time
import subprocess

import os.path
import http.client

functions_file_path = "functions.php"

#URL_GET_ALL = 'http://192.168.5.20/password/get_all'
URL_GET_ALL = "/heating_v2/fake/get_all";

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

async def print_start(chat_id):
    message = "Benvenuto in Smart Thermostat! Questi sono i comandi disponibili:\n"
    for item in range(len(commands)):
        message += commands[item] + ": " + descriptions[item] + "\n"
    
    await bot.sendMessage(chat_id,message, reply_markup=markup)
    

async def on_chat_message(msg):
    content_type, chat_type, chat_id = telepot.glance(msg)
    print('Chat:', content_type, chat_type, chat_id)
    
    if chat_id not in authorized_user:
        print("Not authorized ID:", chat_id)
        await bot.sendMessage(chat_id, "Spiacente, non sei un utente autorizzato!")
        return

    if content_type != 'text':
        await bot.sendMessage(chat_id,"Comando non riconosciuto. Digita /start per la lista dei comandi")
        return
    
    command = msg['text']
    print("Got command:", command)
    
    if command == commands[0]:
        await print_start(chat_id)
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
        
        await bot.sendMessage(chat_id, "Termostato spento")
    elif command == commands[2]:
        if not os.path.exists("schedule/status"):
            # termostat is off, so switch on using PHP functions
            subprocess.call(["php", "/var/www/html/heating/status.php"])
        
        await bot.sendMessage(chat_id, "Termostato acceso")
    elif command == commands[3]:
        # stato del sistema
        if os.path.exists("schedule/status"):
            termostato = "ON"
        else:
            termostato = "OFF"
        data =  "Termostato: " + termostato
        
        try:
            conn = http.client.HTTPConnection("localhost",timeout=5)
            conn.request("GET", URL_GET_ALL)
            r1 = conn.getresponse()
        except:
            await bot.sendMessage(chat_id,"Impossibile connettersi al termostato")
            return
        
        if not r1.status == 200:
            print(r1.status, r1.reason)
            reply = "Impossibile connettersi al termostato: " + str(r1.status) + " " + r1.reason
            await bot.sendMessage(chat_id,reply)
            return
        
        data1 = r1.read()
        #print(data1)
        conn.close()
        
        content = data1.decode("utf-8")    
        tmp = content.split('close')
        tmp = tmp[1].strip()
        result = tmp.split(",")

        # temp = $data[0], humidity = $data[1], hindex = $data[2], status = $data[3], mode = $data[4]
        #print result[3]
        if result[3] == "1":
            riscaldamento = "OFF"
        else:
            riscaldamento = "ON"
        data += "\nRiscaldamento: " + riscaldamento
        data += "\nTemperatura: " + result[0] + " °C" 
        data += "\nUmidita': " + result[1] + " %"
        data += "\nTemp. percepita: " + result[2] + " °C"
        
        await bot.sendMessage(chat_id,data)
    else:
        await bot.sendMessage(chat_id,"Comando non riconosciuto. Digita /start per la lista dei comandi")

TOKEN = '272161765:AAHJSK0-ZGypKY4wuYQd1Wl5hgovDJyg4Eg'

bot = telepot.aio.Bot(TOKEN)
answerer = telepot.aio.helper.Answerer(bot)

loop = asyncio.get_event_loop()
loop.create_task(bot.message_loop({'chat': on_chat_message}))

print('Listening ...')

import socket
socket.setdefaulttimeout(10)

loop.run_forever()
