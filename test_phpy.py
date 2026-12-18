import subprocess

from phpy import PHP

functions_file_path = "functions.php"

URL_GET_ALL = 'http://192.168.5.20/password/get_all';


# check if status is ON --> if schedule/status exists
php_functions = PHP(functions_file_path)
result_raw = php_functions.get_raw('isThermostatActive',[]) # get a return value as a raw string
#result_dict = php_functions.get_dict('isThermostatActive', []) # get return values as a python dictionary
#print result_raw
#print result_dict
