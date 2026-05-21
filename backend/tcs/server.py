import socket

# 1. Create a TCP socket
server_socket = socket.socket(socket.AF_INET, socket.SOCK_STREAM)

# 2. Bind to port 6666
server_socket.bind(('localhost', 6666))

# 3. Listen for incoming connections
server_socket.listen(1)
print("Server is waiting for client...")

# 4. Accept client connection (blocking call)
conn, addr = server_socket.accept()
print(f"Client Connected from {addr}!")

# 5. Receive message from client
message = conn.recv(1024).decode()
print(f"Client says: {message}")

# 6. Close connections
conn.close()
server_socket.close()