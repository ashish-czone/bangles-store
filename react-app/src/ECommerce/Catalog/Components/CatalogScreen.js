import React, { Component } from 'react';
import { Container, Header, Title, Content, Footer, FooterTab, Button, Left, Right, Body, Icon, Text, Drawer, Badge } from 'native-base';
import {bindActionCreators} from "redux";
import {connect} from "react-redux";
import {fetchPaginatedProducts} from "../Actions";
import {Image} from 'react-native'

class CatalogScreen extends Component {

    componentDidMount(){
        this.props.fetchPaginatedProducts();
    }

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
                    <Title>Product List</Title>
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
                    {this.props.productPaginator.data && this.props.productPaginator.data.map(function (product, index) {
                        return <Image key={index} source={{uri: product.image.file_thumbnails.THUMB_SLIDER}}
                                      style={{width: 200, height: 200}}
                        />
                    })}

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

function mapStateToProps(state, props){

    return{
        productPaginator : state.productPaginator
    };
}

function matchDispatchToProps(dispatch, props){
    return bindActionCreators({fetchPaginatedProducts: fetchPaginatedProducts}, dispatch)
}

export default connect(mapStateToProps, matchDispatchToProps)(CatalogScreen);
