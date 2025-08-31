# Senior Promotion Project
New sample promotion project for new promotion process for Senior Engineers in Java

## Prerequisites:
`docker` and `docker-compose` installed

## Setup & Run:

1. startup database:
```bash
docker-compose up -d db
```
2. build and start backend server:
```bash
mvn clean package \
&& docker-compose build promotion-assignment \
&& docker-compose up -d promotion-assignment 
```
4. test backend is working by executing:
```bash
curl --location --request GET 'http://localhost:8000/orders?startDate=2023-01-01&endDate=2023-02-01'
```
it should return values like:
```json
[
    {
        "id": 14103,
        "orderDate": "2025-01-30",
        "customerName": "zbrukkkanm iuwvuyzdxt",
        "totalPrice": 738024
    }
]
```
5. run jmeter container by:

```
rm -rf jmeter/log/* && docker-compose up -d jmeter && docker logs -f senior-jmeter-1
```

6. After it is finished, check the results by going via this link in your browser (note: change path accordingly): 
`file:///path/to/your/senior/project/jmeter/log/index.html`

## Assignment:
Change codebase (code, maven dependencies etc.) and/or database setup (but not the db itself) so the response summary shows at least **80% of successful requests**.
The system should support **100 Transactions/second** with **95th pct response time less than 300 ms**.

### Limitations:
`docker-compose.yml` (especially `deploy.resources.limits` part) **cannot be changed**. **JMX jmeter configuration** cannot be changed either

## Questions:
For any project related questions please ask mykhailo@sombrainc.com
