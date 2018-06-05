import React, { Component } from 'react';
import { Container, Header, Title, Content, Footer, FooterTab, Button, Left, Right, Body, Icon, Text, Drawer, Badge } from 'native-base';
import Products from './ECommerce/Catalog/Components/products'
import * as firebase from 'firebase';
import { GiftedChat } from 'react-native-gifted-chat'

// Initialize Firebase
const firebaseConfig = {
    apiKey: "AIzaSyDKta4UeYYZ8kFBFpdcrHHMHxIZJfi7Td0",
    authDomain: "react-app-f6f63.firebaseapp.com",
    databaseURL: "https://react-app-f6f63.firebaseio.com",
    projectId: "react-app-f6f63",
    storageBucket: "react-app-f6f63.appspot.com",
    messagingSenderId: "1033295432285"
};
const firebaseApp = firebase.initializeApp(firebaseConfig);

export default class HomeScreen extends Component {


    state = {
        messages: [],
    }

    componentWillMount() {
        this.setState({
            messages: [
                {
                    _id: 1,
                    text: 'Hello developer',
                    createdAt: new Date(),
                    user: {
                        _id: 2,
                        name: 'React Native',
                        avatar: 'https://facebook.github.io/react/img/logo_og.png',
                    },
                },
            ],
        })
    }


    onSend(messages = []) {
        this.setState(previousState => ({
            messages: GiftedChat.append(previousState.messages, messages),
        }))
    }

    render() {

            return (
                <GiftedChat
                    messages={this.state.messages}
                    onSend={messages => this.onSend(messages)}
                    user={{
                        _id: 1,
                    }}
                />
            )

    }
}
