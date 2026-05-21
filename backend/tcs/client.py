import socket

# 1. Connect to server (localhost = same PC)
client_socket = socket.socket(socket.AF_INET, socket.SOCK_STREAM)
client_socket.connect(('localhost', 6666))

# 2. Send message to server
message = "Hello Server! Kaise ho?"
client_socket.send(message.encode())

# 3. Close connection
client_socket.close()