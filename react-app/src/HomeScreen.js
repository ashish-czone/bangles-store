import React, { Component } from 'react';
import { Container, Header, Title, Content, Footer, FooterTab, Button, Left, Right, Body, Icon, Text, Drawer, Badge } from 'native-base';
import Products from './ECommerce/Catalog/Components/products'

export default class HomeScreen extends Component {


    render() {

            return (
                    <Container>


                        <Header>
                            <Left>
                                <Button transparent onPress={this.props.navigation.openDrawer}>
                                    <Icon name='menu' />
                                </Button>
                            </Left>
                            <Body>
                            <Title>Bangles Store</Title>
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
                                Welcome to our site!
                            </Text>
                            <Products {...this.props} title={'Latest Products'} type={'latest'}/>
                            <Products {...this.props} title={'Featured Products'} type={'featured'}/>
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
            )

    }
}
