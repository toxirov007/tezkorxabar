# Minimal SMTP sink for local testing: saves each message to mails/
import socketserver, os, time
OUT='./mails'; os.makedirs(OUT, exist_ok=True)
class H(socketserver.StreamRequestHandler):
    def handle(self):
        w=lambda s:self.wfile.write((s+'\r\n').encode())
        w('220 sink ready'); data=None; lines=[]
        while True:
            l=self.rfile.readline()
            if not l: break
            s=l.decode('utf-8','replace').rstrip('\r\n')
            if data is not None:
                if s=='.':
                    open(f'{OUT}/{time.time():.6f}.eml','w').write('\n'.join(lines)); data=None; lines=[]; w('250 OK queued')
                else: lines.append(s)
                continue
            c=s.upper()
            if c.startswith('EHLO') or c.startswith('HELO'): w('250-sink'); w('250 8BITMIME')
            elif c.startswith('MAIL') or c.startswith('RCPT'): w('250 OK')
            elif c=='DATA': data=True; w('354 go')
            elif c=='QUIT': w('221 bye'); break
            else: w('250 OK')
socketserver.ThreadingTCPServer.allow_reuse_address=True
socketserver.ThreadingTCPServer(('127.0.0.1',1025),H).serve_forever()
