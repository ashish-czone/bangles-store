import React, { Component } from 'react';
import { Container, Header, Title, Content, Footer, FooterTab, Button, Left, Right, Body, Icon, Text, Drawer, Badge } from 'native-base';

export default class ProductScreen extends Component {



    render() {
        return <Container>


            <Header>
                <Left>
                    <Button transparent onPress={() => this.props.navigation.navigate('Home')}>
                        <Icon name='arrow-back' />
                    </Button>
                </Left>
                <Body>
                <Title>Product</Title>
                </Body>
                <Right>
                    <Button transparent onPress={this.props.navigation.openDrawer}>
                        <Icon name='cart' />
                        <Badge>
                            <Text>2</Text>
                        </Badge>
                    </Button>
                </Right>
            </Header>
            <Content>
                <Text>
                    Product Section
                </Text>
            </Content>
            <Footer>
                <FooterTab>
                    <Button full>
                        <Text>Cart</Text>
                    </Button>
                </FooterTab>
                <FooterTab>
                    <Button full>
                        <Text>Wishlist</Text>
                    </Button>
                </FooterTab>
            </Footer>
        </Container>

    }
}