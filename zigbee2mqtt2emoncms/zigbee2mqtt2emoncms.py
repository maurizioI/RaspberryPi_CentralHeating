#!/usr/bin/env python3
# -*- coding: utf-8 -*-

# this script converts MQTT messages received from zigbee2mqtt brige into emoncms redable messages
# it subscribes to zigbee2mqtt topics, transalate from JSON to emoncms-resable data, and send data to emon topic
# this file must be run periodically

import paho.mqtt.client as mqtt
import paho.mqtt.subscribe as subscribe
import json
import time

LOCAL_HOST = "localhost"
LOCAL_PORT = 1883

DEBUG = True

def on_connect(client, userdata, flags, rc):
    if DEBUG:
        print("Connected With Result Code ",(rc))


def on_disconnect(client, userdata, rc):
    if DEBUG:
        print("Client Got Disconnected")
    local_client.loop_stop()


def on_message(client, userdata, message):

    try:
        mqtt_received = json.loads(message.payload.decode())
    except:
        print("message not supported:",message)
        return    

    # json data example {"battery":100,"voltage":3115,"temperature":21.95,"humidity":67.96,"linkquality":52}
    topic = message.topic

    if topic == "zigbee2mqtt/bridge/config":
        print("topic not supported:",topic)
        return 
    
    if DEBUG:
        print("topic: " + message.topic + " message: "+message.payload.decode())
        print(mqtt_received)
    
    #clean topic removing zigbee2mqtt
    topic = topic.split('/')[1]

    for data in mqtt_received:
        if DEBUG:
            print(mqtt_received[data])

        local_client.publish('emon/'+topic+'/'+data, mqtt_received[data])

    # compute perceived temperature
    # TODO - sendig temp as hindex for now
    local_client.publish('emon/'+topic+'/hindex',
                         mqtt_received['temperature'])

if __name__ == "__main__":

    local_client = mqtt.Client(client_id="zigbee2mqtt2emoncms", clean_session=True,
                               userdata=None, protocol=mqtt.MQTTv311, transport="tcp")

    local_client.message_callback_add("zigbee2mqtt/#", on_message)

    local_client.on_connect = on_connect
    local_client.on_message = on_message

    local_client.connect(LOCAL_HOST, LOCAL_PORT)

    local_client.subscribe("zigbee2mqtt/sala", qos=0)
    local_client.subscribe("zigbee2mqtt/camera", qos=0)

    local_client.loop_start()

    time.sleep(4) # Wait for connection setup to complete

    local_client.loop_stop()    #Stop loop 

    local_client.disconnect()

    exit(0)
