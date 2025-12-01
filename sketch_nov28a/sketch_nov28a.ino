#include<WiFi.h>
#include<HTTPClient.h>

//const char* ssid = "informatica7";
//const char*  password="Info_@@7";
const char* ssid = "Fastnet-90976";
const char* password = "Yorlet369";

void setup() {
 Serial.begin(115200);
  WiFi.begin(ssid,password);
  while(WiFi.status() != WL_CONNECTED){
    delay(1000);
    Serial.println("Conectandose....");
  }
  Serial.println(WiFi.localIP());
  Serial.println(WiFi.status());
}
void loop() {
  if(WiFi.status() == WL_CONNECTED){
     HTTPClient cliente;
    cliente.begin("http://192.168.101.6:8000/api/sensores");//la ip de tu computadora
    cliente.addHeader("Content-Type","application/json");
    int valor = random(0,70);
    String json = "{\"valor\":" + String(valor) + "}";
    //cliente.POST(json);
    int respuesta = cliente.POST(json);
    if(respuesta>0){
      Serial.println(cliente.getString());
    }else{
      Serial.print("Error: ");
      Serial.println(respuesta);
    }
    cliente.end();
  }
  delay(1000);
}