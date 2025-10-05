# Example-Project-CRS v3 (HTTP-only template override)

- WAF (CRS): http://localhost:9090
- Backend:   http://localhost:9091

Run:
```bash
docker compose up --build
```

Test:
```bash
curl -i "http://localhost:9090/?q=hello"                                  # expect 200
curl -i "http://localhost:9090/?q=1+UNION+SELECT+password+FROM+users"     # expect 403
docker exec -it waf-nginx-crs sh -c 'tail -n 80 /var/log/modsecurity/audit.log'
```
# example-waf-crs
