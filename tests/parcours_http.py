"""Vérifie un parcours utilisateur sur une installation de démonstration jetable."""

import argparse
import re
from datetime import datetime, timedelta
from html import unescape
from http.cookiejar import CookieJar
from pathlib import Path
from urllib.error import HTTPError
from urllib.parse import urlencode
from urllib.request import HTTPCookieProcessor, build_opener
from zoneinfo import ZoneInfo


class Browser:
    def __init__(self, base):
        self.base = base
        self.client = build_opener(HTTPCookieProcessor(CookieJar()))

    def request(self, path, fields=None, status=200):
        data = None if fields is None else urlencode(fields).encode()
        try:
            response = self.client.open(self.base + path, data=data, timeout=30)
        except HTTPError as error:
            response = error
        with response:
            assert response.status == status, (path, response.status, status)
            return response.read().decode()

    def login(self, identity, secret):
        page = self.request('/connexion')
        page = self.request('/connexion', {
            '_csrf_token': token(page, '/connexion'),
            '_username': identity, '_password': secret,
        })
        assert 'Bienvenue' in page, identity


def token(page, action):
    match = re.search(r'<form\b[^>]*action="' + re.escape(action) + r'"[^>]*>(.*?)</form>', page, re.S)
    assert match, action
    field = re.search(r'name="_csrf_token" value="([^"]+)"', match[1])
    assert field, action
    return unescape(field[1])


def city_id(page, name):
    city = re.search(r'<option value="(\d+)"[^>]*>' + re.escape(name) + r'</option>', page)
    assert city, name
    return city[1]


def main():
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument('url')
    parser.add_argument('configuration', type=Path)
    args = parser.parse_args()
    config = dict(line.split('=', 1) for line in args.configuration.read_text().splitlines() if '=' in line)
    secret = config['DEMO_PASSWORD']

    passenger = Browser(args.url)
    passenger.login('passager2@demo.example', secret)
    assert 'Administration' not in passenger.request('/connexion')
    passenger.request('/administration', status=403)

    page = passenger.request('/')
    tomorrow = datetime.now(ZoneInfo('Africa/Casablanca')).date() + timedelta(days=1)
    criteria = {'from': city_id(page, 'Agadir'), 'to': city_id(page, 'Marrakech'), 'date': tomorrow.isoformat()}
    matches = passenger.request('/?' + urlencode(criteria))
    form = re.search(r'action="(/trajets/\d+/reserver)"[^>]*>(.*?)</form>', matches, re.S)
    assert form, 'La portion de démonstration doit être proposée.'
    booking_action, fields = form.groups()
    payload = {
        **criteria,
        '_csrf_token': token(matches, booking_action),
        'departure': re.search(r'name="departure" value="(\d+)"', fields)[1],
        'arrival': re.search(r'name="arrival" value="(\d+)"', fields)[1],
        'quantity': '2',
    }
    assert 'Réservation confirmée' in passenger.request(booking_action, payload)
    history = passenger.request('/mes-reservations')
    cancel = re.search(r'action="(/mes-reservations/\d+/annuler)"', history)[1]
    assert 'remboursement a été simulé' in passenger.request(cancel, {'_csrf_token': token(history, cancel)})
    matches = passenger.request('/?' + urlencode(criteria))
    payload['_csrf_token'] = token(matches, booking_action)
    assert 'Réservation confirmée' in passenger.request(booking_action, payload)

    driver = Browser(args.url)
    driver.login('conducteur@demo.example', secret)
    rides = driver.request('/conducteur/trajets')
    assert 'Omar El Fassi' in rides
    cancel = re.search(r'action="(/conducteur/trajets/\d+/annuler)"', rides)[1]
    assert 'Trajet annulé' in driver.request(cancel, {'_csrf_token': token(rides, cancel)})
    assert 'Annulée par le conducteur' in passenger.request('/mes-reservations')

    reviewer = Browser(args.url)
    reviewer.login('conducteur2@demo.example', secret)
    rides = reviewer.request('/conducteur/trajets')
    review = re.search(r'action="(/reservations/\d+/avis)"', rides)[1]
    assert 'Votre avis a été publié' in reviewer.request(review, {
        '_csrf_token': token(rides, review), 'rating': '5', 'comment': 'Parcours de vérification.',
    })
    rides = reviewer.request('/conducteur/trajets')
    assert 'déjà publié un avis' in reviewer.request(review, {'_csrf_token': token(rides, review), 'rating': '5'})

    admin = Browser(args.url)
    admin.login('admin@demo.example', secret)
    assert 'Administration' in admin.request('/administration')

    page = passenger.request('/connexion')
    passenger.request('/deconnexion', {'_csrf_token': token(page, '/deconnexion')})
    assert 'Se connecter' in passenger.request('/connexion')
    print('Parcours HTTP validé : rôles, recherche, réservation, annulations, avis et déconnexion.')


if __name__ == '__main__':
    main()
